<?php

namespace App\Enums;

enum MessageStatus: string
{
    case New = 'new';
    case Read = 'read';
    case FollowedUp = 'followed_up';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::Read => 'Dibaca',
            self::FollowedUp => 'Ditindaklanjuti',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'warning',
            self::Read => 'gray',
            self::FollowedUp => 'success',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $c) => [$c->value => $c->label()])->all();
    }
}
