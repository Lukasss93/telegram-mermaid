<?php

namespace App\Enums;

use Illuminate\Support\Str;

enum Theme: string
{
    case MermaidDefault = 'mermaid:default';
    case MermaidBase = 'mermaid:base';
    case MermaidDark = 'mermaid:dark';
    case MermaidForest = 'mermaid:forest';
    case MermaidNeutral = 'mermaid:neutral';
    case MermaidNeo = 'mermaid:neo';
    case MermaidNeoDark = 'mermaid:neo-dark';
    case MermaidRedux = 'mermaid:redux';
    case MermaidReduxDark = 'mermaid:redux-dark';
    case MermaidReduxColor = 'mermaid:redux-color';
    case MermaidReduxDarkColor = 'mermaid:redux-dark-color';

    // =================================================================================================================

    case MermanStudioLight = 'merman:studio:light';
    case MermanStudioDark = 'merman:studio:dark';
    case MermanPrismLight = 'merman:prism:light';
    case MermanPrismDark = 'merman:prism:dark';
    case MermanPaperLight = 'merman:paper:light';
    case MermanPaperDark = 'merman:paper:dark';
    case MermanMonographLight = 'merman:monograph:light';
    case MermanMonographDark = 'merman:monograph:dark';
    case MermanSwissLight = 'merman:swiss:light';
    case MermanSwissDark = 'merman:swiss:dark';
    case MermanHighContrastLight = 'merman:high-contrast:light';
    case MermanHighContrastDark = 'merman:high-contrast:dark';
    case MermanGruvboxLight = 'merman:gruvbox:light';
    case MermanGruvboxDark = 'merman:gruvbox:dark';
    case MermanTokyoLight = 'merman:tokyo:light';
    case MermanTokyoDark = 'merman:tokyo:dark';
    case MermanPaperCutLight = 'merman:paper-cut:light';
    case MermanRisoLight = 'merman:riso:light';
    case MermanCarbonCopyLight = 'merman:carbon-copy:light';
    case MermanBlueprintDark = 'merman:blueprint:dark';
    case MermanLacquerDark = 'merman:lacquer:dark';
    case MermanCyberpunkDark = 'merman:cyberpunk:dark';
    case MermanPopArtLight = 'merman:pop-art:light';
    case MermanAuroraLight = 'merman:aurora:light';
    case MermanAuroraDark = 'merman:aurora:dark';
    case MermanSketchLight = 'merman:sketch:light';
    case MermanSketchDark = 'merman:sketch:dark';
    case MermanBauhausLight = 'merman:bauhaus:light';
    case MermanPhosphorDark = 'merman:phosphor:dark';
    case MermanUkiyoLight = 'merman:ukiyo:light';
    case MermanBotanicalLight = 'merman:botanical:light';

    public function label(): string
    {
        $name = Str::headline($this->theme());

        return match ($this->appearance()) {
            'light' => "☀️ $name",
            'dark' => "🌙 $name",
            default => $name,
        };
    }

    public function family(): string
    {
        [$family] = $this->raw();

        return $family;
    }

    public function isMermaid(): bool
    {
        [$type] = $this->raw();

        return $type === 'mermaid';
    }

    public function isMerman(): bool
    {
        [$type] = $this->raw();

        return $type === 'merman';
    }

    public function theme(): string
    {
        [,$theme] = $this->raw();

        return $theme;
    }

    public function appearance(): ?string
    {
        [,,$appearance] = $this->raw();

        return $appearance;
    }

    protected function raw(): array
    {
        return array_pad(explode(':', $this->value), 3, null);
    }
}
