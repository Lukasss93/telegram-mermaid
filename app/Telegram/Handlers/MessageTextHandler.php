<?php

namespace App\Telegram\Handlers;

use App\Actions\DrawDiagram;
use App\Models\Chat;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ChatAction;
use SergiX44\Nutgram\Telegram\Properties\ChatType;
use Throwable;

class MessageTextHandler
{
    public function __invoke(Nutgram $bot): void
    {
        $inputMessage = $bot->message();
        $text = $inputMessage?->text;
        $chatType = $inputMessage?->chat->type;

        //ignore commands
        if ($bot->isCommand()) {
            return;
        }

        //requires a start tag for non-private chats
        if ($chatType !== ChatType::PRIVATE) {
            if (preg_match("/^#mermaid\\s(?<text>[\\s\\S]+)\$/", $text, $matches) === false) {
                return;
            }

            if (!isset($matches['text'])) {
                return;
            }

            $text = $matches['text'];
        }

        try {
            $bot->sendChatAction(ChatAction::UPLOAD_PHOTO);

            $bot->sendPhoto(
                photo: DrawDiagram::run($text, $bot->get(Chat::class)->settings->scale)->toInputFile(),
                reply_to_message_id: $inputMessage?->message_id,
                allow_sending_without_reply: true,
            );

            stats('sent.pm', 'diagram');
        } catch (Throwable $e) {
            report($e);

            $bot->sendMessage(
                text: $e->getMessage(),
                reply_to_message_id: $inputMessage?->message_id,
                allow_sending_without_reply: true,
            );
        }
    }
}
