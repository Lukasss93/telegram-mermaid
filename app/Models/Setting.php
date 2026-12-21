<?php

namespace App\Models;

use App\Enums\Theme;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table(key: 'chat_id', incrementing: false, timestamps: false)]
#[Unguarded]
class Setting extends Model
{
    protected function casts(): array
    {
        return [
            'theme' => Theme::class,
            'scale' => 'integer',
        ];
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class, 'chat_id', 'chat_id');
    }
}
