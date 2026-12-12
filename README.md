# raidlist/laravel

Let players vote for your server on [Raidlist](https://raidlist.eu) and reward them in your Laravel app.
Bot check, cooldown and result all run inside the Raidlist vote frame; your app only shows it and handles the pingback.

## Install

```bash
composer require raidlist/laravel
```

```dotenv
RAIDLIST_SERVER=srv_…
RAIDLIST_SECRET=rl_sig_…   # signing secret, Owner › Vote API
RAIDLIST_KEY=rl_live_…     # optional, only for Raidlist::lookup()
```

At Raidlist, set your pingback URL to `https://your-site/raidlist/pingback`.

## Vote page

```blade
<x-raidlist-vote />                              {{-- account = auth()->id(), lang = app locale --}}
<x-raidlist-vote :account="$player->id" lang="de" theme="dark" />  {{-- theme: light, dark or auto (default) --}}
```

React, Vue or plain HTML frontend? The package also registers `GET /raidlist/ticket` (web middleware, so your session login
applies; 401 for guests). Then the frontend needs nothing else:

```html
<script src="https://raidlist.eu/widget/vote-v1.js" async></script>
<raidlist-vote lang="de" theme="dark"></raidlist-vote>
```

or `<RaidlistVote lang="de" />` from `@raidlist/react` / `@raidlist/vue`. Path: `config('raidlist.ticket_path')`.

## Reward

The package registers `POST /raidlist/pingback` itself (no CSRF; path in `config('raidlist.pingback_path')`), checks the
`Raidlist-Signature` header and fires `Raidlist\Events\VoteReceived` once per vote:

```php
Event::listen(Raidlist\Events\VoteReceived::class, fn ($vote) => giveVotePoints($vote->account));
```

`$vote->account`, `$vote->voteId`, `$vote->status`, `$vote->test`, `$vote->vote` (full pingback data).

- Only `counted` votes; set `reward_discounted` to `true` in the config (`php artisan vendor:publish --tag=raidlist-config`) to get `discounted` ones too.
- Duplicates are dropped via the cache (`raidlist-vote:{id}`, 7 days). Use a shared, persistent cache store (Redis, database); with `array` or a per-server `file` cache a retried pingback can reward twice. A unique index on `vote_id` in your table is the safest guard.
- Without `RAIDLIST_SECRET` every pingback is refused.
- If a listener throws, the answer is 500 and Raidlist retries later. Use synchronous listeners, a queued one cannot report failure.

## More

```php
Raidlist::lookup($voteId);                 // GET /v1/votes/{id}, needs RAIDLIST_KEY
Raidlist\Signature::verify($header, $body, $secret);
```

With a test key's secret, the player ids `test:counted`, `test:discounted`, `test:cooldown` and `test:check_failed` force a result.

## License

MIT
