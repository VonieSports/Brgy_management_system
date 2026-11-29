<?php

namespace App\Models;

use App\Enums\ResidencyStatus;
use Illuminate\Database\Eloquent\Model;
use Yajra\Address\HasAddress;

class Resident extends Model
{
    use HasAddress;

    protected $fillable = [
        'barangay_id',
        'city_id',
        'province_id',
        'region_id',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'phone',
        'email',
        'date_of_birth',
        'place_of_birth',
        'gender',
        'blood_type',
        'religion',
        'profile_photo',
        'street',
        'postal_code',
        'educational_attainment',
        'occupation',
        'monthly_income',
        'employment_status',
        'voter_id',
        'precinct_number',
        'is_registered_voter',
        'senior_citizen_id',
        'pwd_id',
        'is_solo_parent',
        'is_4ps_beneficiary',
        'ip_affiliation',
        'residency_status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth'       => 'date',
            'monthly_income'      => 'decimal:2',
            'is_registered_voter' => 'boolean',
            'is_solo_parent'      => 'boolean',
            'is_4ps_beneficiary'  => 'boolean',
            'residency_status'    => ResidencyStatus::class,
        ];
    }

}