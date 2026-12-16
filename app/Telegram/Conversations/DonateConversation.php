<?php

namespace App\Telegram\Conversations;

use Illuminate\Support\Collection;
use SergiX44\Nutgram\Conversations\InlineMenu;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Payment\LabeledPrice;

class DonateConversation extends InlineMenu
{
    public function start(Nutgram $bot): void
    {
        $this->menuText(message('donate.main'), [
            'parse_mode' => ParseMode::HTML,
            'disable_web_page_preview' => true,
        ]);

        collect(config('donation.amounts'))
            ->chunk(4)
            ->each(function (Collection $chunk) {
                $buttons = $chunk->map(fn (int $price) => new InlineKeyboardButton(
                    text: "$price ⭐",
                    callback_data: "$price@donate",
                    pay: true,
                ));
                $this->addButtonRow(...$buttons);
            });

        stats('donate', 'command');

        $this->showMenu();
    }

    public function donate(Nutgram $bot, string $value): void
    {
        $amount = (int)$value;

        $this->bot->sendInvoice(
            title: trans('donate.donation'),
            description: trans('donate.support_by_donating'),
            payload: 'donation',
            currency: 'XTR',
            prices: [new LabeledPrice("$amount XTR", $amount)],
            provider_token: ''
        );

        if ($bot->isCallbackQuery()) {
            $bot->answerCallbackQuery();
        }

        stats('invoice', 'donate', ['value' => $amount]);

        $this->end();
    }
}
