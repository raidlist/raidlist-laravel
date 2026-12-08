<?php

declare(strict_types=1);

namespace Raidlist\Facades;

use Illuminate\Support\Facades\Facade;
use Raidlist\Client;

/**
 * @method static string ticket(int|string $account, int $ttl = 1800)
 * @method static string widget(int|string $account, string $lang = 'en', string $theme = 'auto')
 * @method static array<string, mixed> lookup(string $voteId)
 *
 * @see Client
 */
final class Raidlist extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}
