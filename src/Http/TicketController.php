<?php

declare(strict_types=1);

namespace Raidlist\Http;

use Illuminate\Http\JsonResponse;
use Raidlist\Client;

/** GET {raidlist.ticket_path} (web group, session auth): fresh ticket for the logged-in player, used by <raidlist-vote>, React and Vue. */
final class TicketController
{
    public function __invoke(Client $raidlist): JsonResponse
    {
        $account = auth()->id();
        $response = $account === null || $account === ''
            ? response()->json(['error' => 'not_signed_in'], 401)
            : response()->json(['ticket' => $raidlist->ticket($account)]);

        return $response->header('Cache-Control', 'no-store, private');
    }
}
