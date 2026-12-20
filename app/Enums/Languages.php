<?php

namespace App\Enums;

enum Languages: string
{
    case Arabic = 'ar';
    case BrazilPortuguese = 'pt_BR';
    case Chinese = 'zh_CN';
    case English = 'en';
    case French = 'fr';
    case German = 'de';
    case Hindi = 'hi';
    case Italian = 'it';
    case Japanese = 'ja';
    case Malayalam = 'ml_IN';
    case Russian = 'ru';
    case Spanish = 'es_ES';
    case Turkish = 'tr';
    case Ukrainian = 'uk';
    case Uzbek = 'uz';

    public function label(): string
    {
        return match ($this) {
            self::Arabic => '🇸🇦 Arabic',
            self::BrazilPortuguese => '🇧🇷 Brazil Portuguese',
            self::Chinese => '🇨🇳 Chinese Simplified',
            self::English => '🇺🇸 English',
            self::French => '🇫🇷 French',
            self::German => '🇩🇪 German',
            self::Hindi => '🇮🇳 Hindi',
            self::Italian => '🇮🇹 Italian',
            self::Japanese => '🇯🇵 Japanese',
            self::Malayalam => '🇮🇳 Malayalam',
            self::Russian => '🇷🇺 Russian',
            self::Spanish => '🇪🇸 Spanish',
            self::Turkish => '🇹🇷 Turkish',
            self::Ukrainian => '🇺🇦 Ukrainian',
            self::Uzbek => '🇺🇿 Uzbek',
        };
    }
}
