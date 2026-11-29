<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case PENDING  = 'Pending';
    case APPROVED = 'Approved';
    case RELEASED = 'Released';
    case REJECTED = 'Rejected';
    case CANCELLED= 'Cancelled';

    public function label(): string { return $this->value; }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
            ->toArray();
    }
}