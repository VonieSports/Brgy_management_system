<?php

namespace App\Enums;

enum FamilyRole: string
{
    case HEAD = 'Head';
    case SPOUSE = 'Spouse';
    case CHILD = 'Child';
    case DEPENDENT = 'Dependent';
    case BOARDER = 'Boarder';

    public function label(): string
    {
        return match ($this) {
            self::HEAD => 'Head of Family',
            self::SPOUSE => 'Spouse',
            self::CHILD => 'Child',
            self::DEPENDENT => 'Dependent',
            self::BOARDER => 'Boarder',
        };
    }
}