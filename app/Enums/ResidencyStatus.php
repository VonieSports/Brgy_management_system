<?php

namespace App\Enums;

enum ResidencyStatus: string
{
    case PERMANENT = 'Permanent';
    case TRANSIENT = 'Transient';
    case MOVED_OUT = 'Moved Out';
    case DECEASED  = 'Deceased';

    public function label(): string
    {
        return match ($this) {
            self::PERMANENT => 'Permanent Resident',
            self::TRANSIENT => 'Transient',
            self::MOVED_OUT => 'Moved Out',
            self::DECEASED  => 'Deceased',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
            ->toArray();
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}