<?php

namespace App\Telegram\Commands;

use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Keyboard\ReplyKeyboardRemove;
use Throwable;

class CancelCommand
{
    public function __invoke(Nutgram $bot): void
    {
        try {
            $bot->endConversation();

            $bot->sendMessage(
                text: trans('common.removing_keyboard'),
                reply_markup: new ReplyKeyboardRemove(true),
            )?->delete();

        } catch (Throwable) {

        }

        stats('cancel', 'command');
    }
}
