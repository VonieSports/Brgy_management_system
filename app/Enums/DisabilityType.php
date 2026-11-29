<?php

namespace App\Enums;

enum DisabilityType: string
{
    case VISUAL = 'Visual Disability';
    case HEARING = 'Hearing Disability';
    case SPEECH = 'Speech and Language Impairment';
    case PSYCHOSOCIAL = 'Psychosocial Disability';
    case CHRONIC = 'Chronic Illness';
    case ORTHOPEDIC = 'Orthopedic (Physical) Disability';
    case LEARNING = 'Learning Disability';
    case OTHER = 'Other';

    public function label(): string
    {
        return $this->value;
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
            ->toArray();
    }
}