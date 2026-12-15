<?php

namespace App\Telegram\Handlers;

use App\Actions\DrawDiagram;
use App\Exceptions\EmptyTextException;
use App\Exceptions\TooLongTextException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Inline\InlineQueryResultPhoto;
use SergiX44\Nutgram\Telegram\Types\Inline\InlineQueryResultsButton;
use Throwable;

class InlineQueryHandler
{
    public function onInlineQuery(Nutgram $bot): void
    {
        $text = Str::of($bot->inlineQuery()->query)->trim();
        $chat_id = $bot->inlineQuery()->from->id;

        try {
            if ($text->isEmpty()) {
                throw new EmptyTextException('The text cannot be empty.');
            }

            if (mb_strlen($text) > config('mermaid.inline.max_chars')) {
                throw new TooLongTextException(sprintf(
                    "The text cannot be longer than %s characters.",
                    config('mermaid.inline.max_chars')
                ));
            }

            $diagram = DrawDiagram::run($text);

            //build result photo
            $resultPhoto = new InlineQueryResultPhoto(
                id: $diagram->hash,
                photo_url: $diagram->toUrl(),
                thumbnail_url: $diagram->toUrl(),
            );

            //send message by file_id
            $bot->answerInlineQuery(
                results: [$resultPhoto],
                cache_time: config('mermaid.inline.cache_time'),
                button: new InlineQueryResultsButton(
                    text: sprintf("Max %s chars. Use the PM to ignore limit.", config('mermaid.inline.max_chars')),
                    start_parameter: 'MAX_TEXT',
                ),
            );

        } catch (EmptyTextException|TooLongTextException) {
            $bot->answerInlineQuery(
                results: [],
                cache_time: config('mermaid.inline.cache_time'),
                button: new InlineQueryResultsButton(
                    text: sprintf("Max %s chars. Use the PM to ignore limit.", config('mermaid.inline.max_chars')),
                    start_parameter: 'MAX_TEXT',
                )
            );
        } catch (Throwable $e) {
            Cache::set("$chat_id-inline_error", $e->getMessage());

            $bot->answerInlineQuery(
                results: [],
                cache_time: config('mermaid.inline.cache_time'),
                button: new InlineQueryResultsButton(
                    text: 'Invalid text. Click here for more info.',
                    start_parameter: 'INVALID_TEXT',
                ),
            );
        }
    }

    public function onChosenInlineResult(Nutgram $bot): void
    {
        stats('sent.inline', 'diagram');
    }

    public function onInvalidInlineText(Nutgram $bot): void
    {
        $chat_id = $bot->userId();
        $bot->sendMessage(Cache::get("$chat_id-inline_error"));
    }
}
