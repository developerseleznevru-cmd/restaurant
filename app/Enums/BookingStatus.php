<?php

namespace App\Enums;

enum BookingStatus: string
{
    case New = 'new';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Новая',
            self::Confirmed => 'Подтверждена',
            self::Cancelled => 'Отменена',
            self::Completed => 'Завершена',
            self::NoShow => 'Не пришли',
        };
    }

    public function isBlocking(): bool
    {
        return in_array($this, [self::New, self::Confirmed], true);
    }

    public static function labels(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status) => [$status->value => $status->label()])
            ->all();
    }

    public static function blocking(): array
    {
        return [self::New->value, self::Confirmed->value];
    }
}
