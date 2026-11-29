<?php

namespace App\Enums;

enum Gender: string
{
   case MALE = 'Male';
    case FEMALE = 'Female';
    case OTHER = 'Other';

    public function label(): string { return $this->value; }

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