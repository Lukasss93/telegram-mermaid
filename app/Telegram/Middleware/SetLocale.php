<?php

namespace App\Telegram\Middleware;

use App\Models\Chat;
use Illuminate\Support\Facades\App;
use SergiX44\Nutgram\Nutgram;

class SetLocale
{
    public function __invoke(Nutgram $bot, $next): void
    {
        /** @var Chat $chat */
        $chat = $bot->get(Chat::class);

        App::setLocale($chat->settings?->locale ?? config('app.locale'));

        $next($bot);
    }
}
