<?php

namespace App\Enums;

enum NutritionStatus: string
{
    case NORMAL = 'Normal';
    case UNDERWEIGHT = 'Underweight';
    case SEVERELY_UNDERWEIGHT = 'Severely Underweight';
    case OVERWEIGHT = 'Overweight';

    public function label(): string
    {
        return match ($this) {
            self::NORMAL => 'Normal Weight',
            self::UNDERWEIGHT => 'Underweight',
            self::SEVERELY_UNDERWEIGHT => 'Severely Underweight',
            self::OVERWEIGHT => 'Overweight',
        };
    }
}