<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Testing\FakeNutgram;
use SergiX44\Nutgram\Testing\RequestData;
use Tests\TestCase;

class SettingsConversationTest extends TestCase
{
    use RefreshDatabase;

    private FakeNutgram $bot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bot = app(Nutgram::class);
    }

    public function test_settings_command_shows_the_current_settings(): void
    {
        $this->bot->willStartConversation();

        $this->bot->hearText('/settings')->reply();

        $this->bot
            ->assertActiveConversation()
            ->assertRaw(fn (RequestData $request) => str_contains($request->get('text'), '🇺🇸 English'));
    }

    public function test_user_can_change_the_language(): void
    {
        $this->bot->willStartConversation();
        $this->bot->hearText('/settings')->reply();
        $this->bot->hearCallbackQueryData('languages')->reply();

        $this->bot->hearCallbackQueryData('it')->reply();

        $this->assertSame('it', Setting::find($this->bot->userId())->locale);
        $this->bot->assertRaw(fn (RequestData $request) => str_contains($request->get('text'), 'Impostazioni'));
    }

    public function test_close_button_ends_the_conversation(): void
    {
        $this->bot->willStartConversation();
        $this->bot->hearText('/settings')->reply();

        $this->bot->hearCallbackQueryData('close')->reply();

        $this->bot
            ->assertNoConversation()
            ->assertCalled('deleteMessage');
    }
}
