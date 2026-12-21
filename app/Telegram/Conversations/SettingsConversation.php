<?php

namespace App\Telegram\Conversations;

use App\Enums\Language;
use App\Enums\Theme;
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
                'language' => Language::tryFrom($settings->locale)?->label() ?? $settings->locale,
                'scale' => $settings->scale,
                'theme' => $settings->theme,
            ]), [
                'parse_mode' => ParseMode::HTML,
            ])
            ->addButtonRow(
                new InlineKeyboardButton('🌐 '.trans('settings.language'), callback_data: 'languages@showLanguages'),
                new InlineKeyboardButton('🔍 '.trans('settings.scale'), callback_data: 'scales@showScales'),
            )
            ->addButtonRow(
                new InlineKeyboardButton('🎨 '.trans('settings.theme'), callback_data: 'themes@showThemes'),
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

        collect(Language::cases())
            ->map(fn (Language $language) => new InlineKeyboardButton(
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
        $language = Language::tryFrom($value);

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

    protected function showThemes(Nutgram $bot): void
    {
        $this
            ->clearButtons()
            ->menuText(trans('settings.choose_theme_family'))
            ->addButtonRow(
                new InlineKeyboardButton('Mermaid', callback_data: 'mermaid@showThemeFamily'),
                new InlineKeyboardButton('Merman', callback_data: 'merman@showThemeFamily'),
            )
            ->addButtonRow($this->backButton())
            ->showMenu();
    }

    protected function showThemeFamily(Nutgram $bot, string $family): void
    {
        $current = $this->settings($bot)->theme;

        $this
            ->clearButtons()
            ->menuText(trans('settings.choose_theme'));

        collect(Theme::cases())
            ->filter(fn (Theme $theme) => $theme->family() === $family)
            ->map(fn (Theme $theme) => new InlineKeyboardButton(
                text: ($theme === $current ? '✅ ' : '').$theme->label(),
                callback_data: "{$theme->value}@setTheme",
            ))
            ->chunk(2)
            ->each(fn (Collection $row) => $this->addButtonRow(...$row->values()));

        $this
            ->addButtonRow($this->backButton('themes@showThemes'))
            ->showMenu();
    }

    protected function setTheme(Nutgram $bot, string $value): void
    {
        $theme = Theme::tryFrom($value);

        if ($theme === null) {
            $this->showThemes($bot);

            return;
        }

        $this->settings($bot)->update(['theme' => $theme]);

        stats('settings.theme', 'settings', ['theme' => $theme->value]);

        $this->showMain($bot);
    }

    private function backButton(string $callbackData = 'back@showMain'): InlineKeyboardButton
    {
        return new InlineKeyboardButton('🔙 '.trans('settings.back'), callback_data: $callbackData);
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
