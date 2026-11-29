<?php

namespace App\Enums;

enum OwnershipStatus: string
{
   case OWNER    = 'Owner';
    case RENTER   = 'Renter';
    case SHARED   = 'Shared';
    case CARETAKER= 'Caretaker';
    case INFORMAL = 'Informal Settler';

    public function label(): string { return $this->value; }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
            ->toArray();
    }
}