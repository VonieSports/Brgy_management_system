<?php

namespace App\Enums;

enum BusinessStatus: string
{
    case ACTIVE   = 'Active';
    case EXPIRED  = 'Expired';
    case REVOKED  = 'Revoked';
    case PENDING  = 'Pending';

    public function label(): string { return $this->value; }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
            ->toArray();
    }
}