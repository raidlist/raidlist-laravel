<?php

declare(strict_types=1);

namespace Raidlist\Events;

/** A player voted for your server. Fired once per vote_id (counted votes; discounted too with raidlist.reward_discounted). */
final readonly class VoteReceived
{
    /** @param  array<string, mixed>  $vote  the pingback's "data" (vote_id, account, status, reason, test, next_vote_at) */
    public function __construct(
        public string $account,
        public string $voteId,
        public string $status,
        public bool $test,
        public array $vote,
    ) {}
}
