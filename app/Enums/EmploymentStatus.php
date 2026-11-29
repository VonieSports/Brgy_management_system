<?php

namespace App\Enums;

enum EmploymentStatus: string
{
    case EMPLOYED = 'Employed';
    case SELF_EMPLOYED = 'Self-Employed';
    case UNEMPLOYED = 'Unemployed';
    case STUDENT = 'Student';
    case RETIRED = 'Retired';

    public function label(): string
    {
        return match ($this) {
            self::EMPLOYED => 'Employed',
            self::SELF_EMPLOYED => 'Self-Employed',
            self::UNEMPLOYED => 'Unemployed',
            self::STUDENT => 'Student',
            self::RETIRED => 'Retired',
        };
    }
}