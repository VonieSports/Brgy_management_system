<?php

namespace App\Enums;

enum BlotterStatus: string
{
    case FILED       = 'Filed';
    case ONGOING     = 'Ongoing';
    case MEDIATION   = 'For Mediation';
    case SETTLED     = 'Settled';
    case DISMISSED   = 'Dismissed';
    case ESCALATED   = 'Escalated';

    public function label(): string { return $this->value; }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
            ->toArray();
    }
}