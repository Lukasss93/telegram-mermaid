<?php

namespace App\Telegram\Conversations;

use App\Enums\Languages;
use App\Models\Chat;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use SergiX44\Nutgram\Conversations\InlineMenu;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;

class SettingsConversation extends InlineMenu
{
    public function start(Nutgram $bot): void
    {
        stats('settings', 'command');

        $this->showMain($bot);
    }

    protected function showMain(Nutgram $bot): void
    {
        $settings = $this->settings($bot);

        $this
            ->clearButtons()
            ->menuText(message('settings.main', [
                'language' => Languages::tryFrom($settings->locale)?->label() ?? $settings->locale,
                'scale' => $settings->scale,
            ]), [
                'parse_mode' => ParseMode::HTML,
            ])
            ->addButtonRow(
                new InlineKeyboardButton('🌐 '.trans('settings.language'), callback_data: 'languages@showLanguages'),
                new InlineKeyboardButton('🔍 '.trans('settings.scale'), callback_data: 'scales@showScales'),
            )
            ->addButtonRow(
                new InlineKeyboardButton('❌ '.trans('common.close'), callback_data: 'close@end'),
            )
            ->showMenu();
    }

    protected function showLanguages(Nutgram $bot): void
    {
        $current = $this->settings($bot)->locale;

        $this
            ->clearButtons()
            ->menuText(trans('settings.choose_language'));

        collect(Languages::cases())
            ->map(fn (Languages $language) => new InlineKeyboardButton(
                text: ($language->value === $current ? '✅ ' : '').$language->label(),
                callback_data: "{$language->value}@setLanguage",
            ))
            ->chunk(2)
            ->each(fn (Collection $row) => $this->addButtonRow(...$row->values()));

        $this
            ->addButtonRow($this->backButton())
            ->showMenu();
    }

    protected function setLanguage(Nutgram $bot, string $value): void
    {
        $language = Languages::tryFrom($value);

        if ($language === null) {
            $this->showLanguages($bot);

            return;
        }

        $this->settings($bot)->update(['locale' => $language->value]);
        App::setLocale($language->value);

        stats('settings.language', 'settings', ['locale' => $language->value]);

        $this->showMain($bot);
    }

    protected function showScales(Nutgram $bot): void
    {
        $current = $this->settings($bot)->scale;

        $buttons = collect(config('mermaid.scales'))
            ->map(fn (int $scale) => new InlineKeyboardButton(
                text: ($scale === $current ? '✅ ' : '')."{$scale}x",
                callback_data: "{$scale}@setScale",
            ));

        $this
            ->clearButtons()
            ->menuText(trans('settings.choose_scale'))
            ->addButtonRow(...$buttons)
            ->addButtonRow($this->backButton())
            ->showMenu();
    }

    protected function setScale(Nutgram $bot, string $value): void
    {
        $scale = (int) $value;

        if (! in_array($scale, config('mermaid.scales'), true)) {
            $this->showScales($bot);

            return;
        }

        $this->settings($bot)->update(['scale' => $scale]);

        stats('settings.scale', 'settings', ['scale' => $scale]);

        $this->showMain($bot);
    }

    private function backButton(): InlineKeyboardButton
    {
        return new InlineKeyboardButton('🔙 '.trans('settings.back'), callback_data: 'back@showMain');
    }

    /**
     * Read from the Chat loaded by the CollectChat middleware on every update,
     * so the serialized conversation never holds a model.
     */
    private function settings(Nutgram $bot): Setting
    {
        return $bot->get(Chat::class)->settings;
    }
}
