<?php

declare(strict_types=1);

namespace Raidlist;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\RequestException;
use Throwable;

/** Tickets and the vote frame come from raidlist/php, so every package renders the same HTML. */
final readonly class Client
{
    private Raidlist $raidlist;

    public function __construct(
        private Factory $http,
        string $server,
        private string $secret,
        private ?string $key = null,
        private string $base = 'https://api.raidlist.eu',
    ) {
        $this->raidlist = new Raidlist($server, $secret, $key, $base);
    }

    /** Signed ticket for your own frontend (React, Vue …), valid 30 minutes. */
    public function ticket(int|string $account, int $ttl = 1800): string
    {
        return $this->raidlist->ticket($account, $ttl);
    }

    /** Raidlist vote page for one player: target of your own vote button or link (popup or tab). */
    public function voteUrl(int|string $account, string $lang = 'en', string $theme = 'auto'): string
    {
        return $this->raidlist->voteUrl($account, $lang, $theme);
    }

    /** HTML of the vote frame (web component plus noscript iframe). Theme: light, dark or auto. */
    public function widget(int|string $account, string $lang = 'en', string $theme = 'auto'): string
    {
        return $this->raidlist->widget($account, $lang, $theme);
    }

    /**
     * One of your votes, up to 7 days old (GET /v1/votes/{id}). Retries 429 and 5xx.
     *
     * @return array<string, mixed>
     */
    public function lookup(string $voteId): array
    {
        try {
            $json = $this->http->withToken((string) $this->key)
                ->withHeaders(['X-Signature' => Signature::make('', $this->secret), 'User-Agent' => 'raidlist-laravel/2'])
                ->acceptJson()->timeout(5)
                ->retry([1000, 4000, 16000], when: fn (Throwable $e): bool => ! $e instanceof RequestException || $e->response->status() === 429 || $e->response->serverError(), throw: false)
                ->get(rtrim($this->base, '/').'/v1/votes/'.rawurlencode($voteId))
                ->json();
        } catch (ConnectionException) {
            $json = null;
        }

        return is_array($json) ? $json : ['error' => ['code' => 'unavailable', 'message' => 'No answer from Raidlist.']];
    }
}
