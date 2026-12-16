<?php

namespace App\ValueObjects;

use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;
use Illuminate\Image\Image;

readonly class RenderedDiagram
{
    public function __construct(public string $hash, public string $text, public string $bytes)
    {
    }

    public function toUrl(): string
    {
        return route('render.inline', $this->hash);
    }

    public function toInputFile(): InputFile
    {
        return InputFile::makeFromString($this->bytes, sprintf('%s.png', $this->hash));
    }

    public function toImage(): Image
    {
        return new Image($this->bytes);
    }
}
