<?php
/** @var SergiX44\Nutgram\Nutgram $bot */

use App\Telegram\Commands\AboutCommand;
use App\Telegram\Commands\CancelCommand;
use App\Telegram\Commands\DonateCommand;
use App\Telegram\Commands\PrivacyCommand;
use App\Telegram\Commands\StartCommand;
use App\Telegram\Commands\StatsCommand;
use App\Telegram\Conversations\FeedbackConversation;
use App\Telegram\Conversations\SettingsConversation;
use App\Telegram\Handlers\ExceptionHandler;
use App\Telegram\Handlers\InlineQueryHandler;
use App\Telegram\Handlers\MessageTextHandler;
use App\Telegram\Handlers\UpdateChatStatusHandler;
use App\Telegram\Middleware\CheckMaintenance;
use App\Telegram\Middleware\CollectChat;
use App\Telegram\Middleware\SetLocale;
use SergiX44\Nutgram\Nutgram;

/*
|--------------------------------------------------------------------------
| Global middlewares
|--------------------------------------------------------------------------
*/

$bot->middleware(CollectChat::class);
$bot->middleware(SetLocale::class);
$bot->middleware(CheckMaintenance::class);

/*
|--------------------------------------------------------------------------
| Bot commands
|--------------------------------------------------------------------------
*/

$bot->onCommand('start', StartCommand::class)->description('Welcome message');
$bot->onCommand('help', StartCommand::class)->description('Help message');
$bot->onCommand('about', AboutCommand::class)->description('About the bot');
$bot->onCommand('privacy', PrivacyCommand::class)->description('Privacy Policy');
$bot->onCommand('stats', StatsCommand::class)->description('Show bot statistics');
$bot->onCommand('settings', SettingsConversation::class)->description('Change the bot settings');

$bot->group(function (Nutgram $bot) {
    $bot->onCommand('donate', DonateCommand::class)->description('Make a donation');
    $bot->onCommand('terms', [DonateCommand::class, 'terms']);
    $bot->onCommand('paysupport', [DonateCommand::class, 'support']);
    $bot->onCommand('support', [DonateCommand::class, 'support']);
    $bot->onPreCheckoutQuery([DonateCommand::class, 'preCheckout']);
    $bot->onSuccessfulPayment([DonateCommand::class, 'successful']);
})->unless(config('donation.enabled'));

$bot->onCommand('feedback', FeedbackConversation::class)->description('Send a feedback about the bot');
$bot->onCommand('cancel', CancelCommand::class)->description('Close a conversation or a keyboard');

/*
|--------------------------------------------------------------------------
| Bot handlers
|--------------------------------------------------------------------------
*/
$bot->onMyChatMember(UpdateChatStatusHandler::class);
$bot->onText('.*', MessageTextHandler::class);
$bot->onInlineQuery([InlineQueryHandler::class, 'onInlineQuery']);
$bot->onChosenInlineResult([InlineQueryHandler::class, 'onChosenInlineResult']);
$bot->onCommand('start INVALID_TEXT', [InlineQueryHandler::class, 'onInvalidInlineText']);
$bot->onCommand('start MAX_TEXT', StartCommand::class);
$bot->onCallbackQueryData('source:{hash}', [InlineQueryHandler::class, 'onSource']);

/*
|--------------------------------------------------------------------------
| Exception handlers
|--------------------------------------------------------------------------
*/

$bot->onApiError(ExceptionHandler::class);
$bot->onException(ExceptionHandler::class);
