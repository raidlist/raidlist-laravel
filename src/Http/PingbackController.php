<?php

declare(strict_types=1);

namespace Raidlist\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Raidlist\Events\VoteReceived;
use Raidlist\Signature;
use Throwable;

/** POST {raidlist.pingback_path}: Raidlist reports a stored vote. Answers 2xx only once the vote is handled, otherwise Raidlist retries. */
final class PingbackController
{
    public function __invoke(Request $request): JsonResponse
    {
        $body = $request->getContent();
        if (! Signature::verify((string) $request->header('Raidlist-Signature'), $body, (string) config('raidlist.secret'))) {
            return response()->json(['error' => 'invalid_signature'], 401);
        }

        $event = json_decode($body, true);
        $vote = is_array($event) && is_array($event['data'] ?? null) ? $event['data'] : null;
        if (! is_array($event) || ! is_array($vote) || ! is_string($vote['vote_id'] ?? null) || ! is_string($vote['account'] ?? null) || ! is_string($vote['status'] ?? null)) {
            return response()->json(['error' => 'invalid_body'], 400);
        }
        $wanted = ($event['type'] ?? null) === 'vote.created'
            && ($vote['status'] === 'counted' || ((bool) config('raidlist.reward_discounted') && $vote['status'] === 'discounted'));
        if (! $wanted) {
            return response()->json(['ok' => true, 'rewarded' => false]);
        }

        $key = 'raidlist-vote:'.$vote['vote_id'];
        if (! Cache::add($key, true, now()->addDays(7))) {
            return response()->json(['ok' => true, 'rewarded' => false, 'duplicate' => true]);
        }

        try {
            event(new VoteReceived($vote['account'], $vote['vote_id'], $vote['status'], (bool) ($vote['test'] ?? false), $vote));
        } catch (Throwable $e) {
            Cache::forget($key);
            report($e);

            return response()->json(['error' => 'reward_failed'], 500);
        }

        return response()->json(['ok' => true, 'rewarded' => true]);
    }
}
