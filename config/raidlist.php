<?php

declare(strict_types=1);

return [
    // Your server id from Raidlist (srv_…)
    'server' => env('RAIDLIST_SERVER'),

    // Signing secret from Owner › Vote API (rl_sig_…): signs tickets, verifies pingbacks
    'secret' => env('RAIDLIST_SECRET'),

    // API key (rl_live_…), only needed for Raidlist::lookup()
    'key' => env('RAIDLIST_KEY'),

    'base' => env('RAIDLIST_BASE', 'https://api.raidlist.eu'),

    // The package registers POST {pingback_path}; enter https://your-site/{pingback_path} as pingback URL at Raidlist
    'pingback_path' => 'raidlist/pingback',

    // GET {ticket_path} (web middleware, session login) hands the vote frame a ticket for the logged-in user
    'ticket_path' => 'raidlist/ticket',

    // GET {vote_path} (web middleware, session login): your own vote button or link points here, it opens the Raidlist vote page
    'vote_path' => 'raidlist/vote',

    // Also fire VoteReceived for discounted votes (for example from datacenter IPs)
    'reward_discounted' => false,
];
