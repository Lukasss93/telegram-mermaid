<?php

namespace App\Telegram\Commands;

use App\Telegram\Conversations\DonateConversation;
use SergiX44\Nutgram\Nutgram;

class DonateCommand
{
    public function __invoke(Nutgram $bot): void
    {
        DonateConversation::begin($bot);
    }

    public function preCheckout(Nutgram $bot): void
    {
        $bot->answerPreCheckoutQuery(true);

        stats('precheckout', 'donate');
    }

    public function successful(Nutgram $bot): void
    {
        $bot->sendMessage(trans('donate.thanks'));

        stats('successful', 'donate');
    }

    public function terms(Nutgram $bot): void
    {
        $bot->sendMessage(config('donation.terms'));

        stats('terms', 'donate');
    }

    public function support(Nutgram $bot): void
    {
        $bot->sendMessage(config('donation.support'));

        stats('support', 'donate');
    }
}
