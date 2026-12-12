<?php

declare(strict_types=1);

namespace Raidlist;

/**
 * Signature as used by the Raidlist API: HMAC-SHA256 over "{t}.{body}", sent as "t=…,v1=…"
 * (header X-Signature on votes, Raidlist-Signature on webhooks).
 */
final class Signature
{
    public static function make(string $body, string $secret, ?int $timestamp = null): string
    {
        $t = $timestamp ?? time();

        return "t={$t},v1=".hash_hmac('sha256', "{$t}.{$body}", $secret);
    }

    /**
     * True if the header was made with this secret for this body, at most $tolerance seconds ago.
     * After a webhook secret rotation the header carries two v1 values for 24 hours; one match is enough.
     */
    public static function verify(string $header, string $body, string $secret, int $tolerance = 300): bool
    {
        // Ohne Secret (RAIDLIST_SECRET fehlt) könnte jeder eine gültige Signatur berechnen
        if ($secret === '' || preg_match('/^t=(\d+)((?:,v1=[a-f0-9]{64}){1,2})$/', $header, $m) !== 1 || abs(time() - (int) $m[1]) > $tolerance) {
            return false;
        }
        $expected = hash_hmac('sha256', "{$m[1]}.{$body}", $secret);
        preg_match_all('/v1=([a-f0-9]{64})/', $m[2], $sigs);

        return array_filter($sigs[1], fn (string $sig): bool => hash_equals($expected, $sig)) !== [];
    }
}
