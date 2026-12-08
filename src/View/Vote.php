<?php

declare(strict_types=1);

namespace Raidlist\View;

use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use Raidlist\Client;

/** <x-raidlist-vote /> – vote frame for the logged-in user (or :account="…"), in the app's locale (or lang="de"), theme="light|dark" (default auto). Renders nothing for guests. */
final class Vote extends Component
{
    public function __construct(public int|string|null $account = null, public ?string $lang = null, public string $theme = 'auto') {}

    public function render(): HtmlString
    {
        $account = $this->account ?? auth()->id();
        if ($account === null || $account === '') {
            return new HtmlString(''); // guests: nothing to vote with – show your login link instead
        }

        return new HtmlString(app(Client::class)->widget($account, $this->lang ?? app()->getLocale(), $this->theme));
    }
}
