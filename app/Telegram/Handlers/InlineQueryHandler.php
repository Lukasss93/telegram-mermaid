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
use SergiX44\Nutgram\Telegram\Types\Input\InputMediaPhoto;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use SergiX44\Nutgram\Telegram\Types\RichMessage\InputRichBlock\InputRichBlockDetails;
use SergiX44\Nutgram\Telegram\Types\RichMessage\InputRichBlock\InputRichBlockParagraph;
use SergiX44\Nutgram\Telegram\Types\RichMessage\InputRichBlock\InputRichBlockPhoto;
use SergiX44\Nutgram\Telegram\Types\RichMessage\InputRichMessage;
use SergiX44\Nutgram\Telegram\Types\RichMessage\InputRichMessageContent;
use Throwable;

class InlineQueryHandler
{
    public function onInlineQuery(Nutgram $bot): void
    {
        $text = Str::of($bot->inlineQuery()->query)->trim();
        $chat_id = $bot->inlineQuery()->from->id;

        try {
            if ($text->isEmpty()) {
                throw new EmptyTextException(trans('diagram.empty_text'));
            }

            if (mb_strlen($text) > config('mermaid.inline.max_chars')) {
                throw new TooLongTextException(trans('diagram.too_long_text', [
                    'max' => config('mermaid.inline.max_chars'),
                ]));
            }

            $diagram = DrawDiagram::run($text);

            //build result photo
            $resultPhoto = new InlineQueryResultPhoto(
                id: $diagram->hash,
                photo_url: $diagram->toUrl(),
                thumbnail_url: $diagram->toUrl(),
                reply_markup: new InlineKeyboardMarkup()
                    ->addRow(new InlineKeyboardButton(trans('diagram.source'), callback_data: 'source:'.$diagram->hash)),
            );

            //send message by file_id
            $bot->answerInlineQuery(
                results: [$resultPhoto],
                cache_time: config('mermaid.inline.cache_time'),
                button: new InlineQueryResultsButton(
                    text: trans('diagram.inline_limit', ['max' => config('mermaid.inline.max_chars')]),
                    start_parameter: 'MAX_TEXT',
                ),
            );

        } catch (EmptyTextException|TooLongTextException) {
            $bot->answerInlineQuery(
                results: [],
                cache_time: config('mermaid.inline.cache_time'),
                button: new InlineQueryResultsButton(
                    text: trans('diagram.inline_limit', ['max' => config('mermaid.inline.max_chars')]),
                    start_parameter: 'MAX_TEXT',
                )
            );
        } catch (Throwable $e) {
            Cache::set("$chat_id-inline_error", $e->getMessage());

            $bot->answerInlineQuery(
                results: [],
                cache_time: config('mermaid.inline.cache_time'),
                button: new InlineQueryResultsButton(
                    text: trans('diagram.invalid_text'),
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

    public function onSource(Nutgram $bot, string $hash): void
    {
        $diagram = DrawDiagram::fromHash($hash);

        if ($diagram === null) {
            $bot->answerCallbackQuery(text: trans('diagram.source_unavailable'));

            return;
        }

        $bot->sendMessage(
            text: $diagram->text,
            chat_id: $bot->userId(),
        );

        $bot->answerCallbackQuery(text: trans('diagram.source_sent'));
    }
}
