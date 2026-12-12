<?php

declare(strict_types=1);

namespace Raidlist\Http;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Raidlist\Client;
use Symfony\Component\HttpFoundation\Response;

/**
 * GET {raidlist.vote_path} (web group, session auth): target of your own vote button or link. Signs a ticket for the
 * logged-in player and redirects to the Raidlist vote page. Guests go to the login (route "login"), if there is one.
 */
final class VoteController
{
    public function __invoke(Request $request, Client $raidlist): Response
    {
        $account = auth()->id();
        if ($account === null || $account === '') {
            return Route::has('login') ? redirect()->guest(route('login')) : response('Please sign in to vote.', 401);
        }
        $lang = $request->query('lang', app()->getLocale());
        $theme = $request->query('theme', 'auto');

        return new RedirectResponse($raidlist->voteUrl($account, is_string($lang) ? $lang : 'en', is_string($theme) ? $theme : 'auto'), 302, [
            'Cache-Control' => 'no-store, private',
            // Raidlist checks that the vote page was opened from your website
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
        ]);
    }
}
