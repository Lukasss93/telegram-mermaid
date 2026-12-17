<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use SergiX44\Nutgram\Telegram\Types\User\User;

#[Table(key: 'chat_id', incrementing: false)]
#[Unguarded]
class Chat extends Model
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'blocked_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Chat $chat) {
            $chat->settings()->create();
        });
    }

    public function settings(): HasOne
    {
        return $this->hasOne(Setting::class, 'chat_id', 'chat_id');
    }

    public static function findFromUser(?User $user): ?Chat
    {
        if ($user === null) {
            return null;
        }

        $chat = self::find($user->id);

        return $chat ?? null;
    }
}
