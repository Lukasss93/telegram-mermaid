<?php

namespace Tests\Feature;

use App\Actions\DrawDiagram;
use App\Enums\Theme;
use App\Models\Chat;
use App\ValueObjects\RenderedDiagram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ChatType;
use SergiX44\Nutgram\Telegram\Types\Chat\Chat as TelegramChat;
use SergiX44\Nutgram\Telegram\Types\User\User;
use Tests\TestCase;

class MessageTextHandlerTest extends TestCase
{
    use RefreshDatabase;

    public function test_diagram_is_drawn_with_the_user_settings(): void
    {
        $chat = Chat::create(['chat_id' => 123456789, 'type' => 'private', 'first_name' => 'Ada']);
        $chat->settings->update(['scale' => 10, 'theme' => Theme::MermanTokyoDark]);
        DrawDiagram::shouldRun()
            ->once()
            ->with('graph TD; A-->B', 10, Theme::MermanTokyoDark)
            ->andReturn(new RenderedDiagram('hash', 'graph TD; A-->B', 'png-bytes'));
        $bot = app(Nutgram::class)
            ->setCommonUser(User::make(123456789, false, 'Ada'))
            ->setCommonChat(TelegramChat::make(123456789, ChatType::PRIVATE));

        $bot->hearText('graph TD; A-->B')->reply();

        $bot->assertCalled('sendPhoto');
    }
}
