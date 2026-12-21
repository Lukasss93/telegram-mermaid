<?php

namespace Tests\Feature;

use App\Enums\Theme;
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
            ->assertRaw(fn (RequestData $request) => str_contains($request->get('text'), '🇺🇸 English')
                && str_contains($request->get('text'), '5x')
                && str_contains($request->get('text'), 'Mermaid · Default'));
    }

    public function test_user_can_change_the_scale(): void
    {
        $this->bot->willStartConversation();
        $this->bot->hearText('/settings')->reply();
        $this->bot->hearCallbackQueryData('scales')->reply();

        $this->bot->hearCallbackQueryData('10')->reply();

        $this->assertSame(10, Setting::find($this->bot->userId())->scale);
        $this->bot
            ->assertActiveConversation()
            ->assertReply('editMessageText', index: 0)
            ->assertRaw(fn (RequestData $request) => str_contains($request->get('text'), '10x'));
    }

    public function test_scale_outside_the_allowed_values_is_ignored(): void
    {
        $this->bot->willStartConversation();
        $this->bot->hearText('/settings')->reply();
        $this->bot->hearCallbackQueryData('scales')->reply();

        $this->bot->hearCallbackQueryData('3')->reply();

        $this->assertSame(5, Setting::find($this->bot->userId())->scale);
        $this->bot->assertActiveConversation();
    }

    public function test_user_can_change_the_theme(): void
    {
        $this->bot->willStartConversation();
        $this->bot->hearText('/settings')->reply();
        $this->bot->hearCallbackQueryData('themes')->reply();
        $this->bot->hearCallbackQueryData('merman')->reply();

        $this->bot->hearCallbackQueryData('merman:tokyo:dark')->reply();

        $this->assertSame(Theme::MermanTokyoDark, Setting::find($this->bot->userId())->theme);
        $this->bot
            ->assertActiveConversation()
            ->assertRaw(fn (RequestData $request) => str_contains($request->get('text'), 'Merman · 🌙 Tokyo'));
    }

    public function test_theme_family_lists_only_its_themes(): void
    {
        $this->bot->willStartConversation();
        $this->bot->hearText('/settings')->reply();
        $this->bot->hearCallbackQueryData('themes')->reply();

        $this->bot->hearCallbackQueryData('mermaid')->reply();

        $this->bot->assertRaw(function (RequestData $request) {
            $buttons = collect($request->get('reply_markup')['inline_keyboard'])
                ->flatten(1)
                ->pluck('callback_data');

            return $buttons->contains('mermaid:neo-dark')
                && $buttons->doesntContain('merman:tokyo:dark')
                && $buttons->contains('themes');
        });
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
