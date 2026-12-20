<?php

namespace App\Actions;

use App\ValueObjects\RenderedDiagram;
use Illuminate\Support\Facades\Cache;
use Lorisleiva\Actions\Concerns\AsAction;
use Lukasss93\MermanPhp\Merman;
use Lukasss93\MermanPhp\Options;
use function Illuminate\Support\minutes;

class DrawDiagram
{
    use AsAction;

    public function handle(string $text, int $scale): RenderedDiagram
    {
        $hash = md5(sprintf('%d:%s', $scale, $text));

        return Cache::remember(
            key: sprintf('diagram:%s', $hash),
            ttl: minutes(60),
            callback: function () use ($hash, $text, $scale) {
                $bytes = new Merman()->renderPng(
                    source: $text,
                    options: Options::make()
                        ->scale($scale)
                        ->mermaidTheme('default')
                        //->theme('blueprint')
                );

                return new RenderedDiagram($hash, $text, $bytes);
            }
        );
    }

    public static function fromHash(string $hash): ?RenderedDiagram
    {
        return Cache::get(sprintf('diagram:%s', $hash));
    }
}
