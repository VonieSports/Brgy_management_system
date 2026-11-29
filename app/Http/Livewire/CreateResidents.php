<?php

use App\Enums\Gender;
use App\Enums\ResidencyStatus;
use App\Models\CivilStatus;
use App\Models\DisabilityType;
use App\Models\Resident;
use App\Models\Region;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use App\Traits\HandlePhone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] class extends Component
{
    use WithFileUploads, HandlePhone;

    // ═══ Personal ═══
    public string $first_name = '';
    public ?string $middle_name = null;
    public string $last_name = '';
    public ?string $suffix = null;
    public string $date_of_birth = '';
    public ?string $place_of_birth = null;
    public ?string $blood_type = null;
    public ?string $religion = null;
    public $profile_photo = null;

    // ═══ Gender (enum + Other) ═══
    public string $gender = 'Male';
    public ?string $gender_other = null;

    // ═══ Civil Status (FK + Other) ═══
    public ?int $civil_status_id = null;
    public ?string $civil_status_other = null;

    // ═══ Disability (FK + description) ═══
    public ?int $disability_type_id = null;
    public ?string $disability_description = null;

    // ═══ Contact ═══
    public ?string $mobile_number = '';
    public ?string $email = null;

    // ═══ Address (using yajra/laravel-address) ═══
    public ?string $street = null;
    public ?int $barangay_id = null;
    public ?int $city_id = null;
    public ?int $province_id = null;
    public ?int $region_id = null;
    public ?string $postal_code = null;

    // ═══ Socio-economic ═══
    public ?string $educational_attainment = null;
    public ?string $employment_status = null;
    public ?string $occupation_category = null;
    public ?string $occupation_sub_category = null;
    public ?string $occupation_other_specify = null;
    public ?string $monthly_income_range = null;

    // ═══ Government IDs / Flags ═══
    public ?string $voter_id = null;
    public ?string $precinct_number = null;
    public bool $is_registered_voter = false;
    public ?string $senior_citizen_id = null;
    public ?string $pwd_id = null;
    public bool $is_solo_parent = false;
    public bool $is_4ps_beneficiary = false;
    public ?string $ip_affiliation = null;

    // ═══ Residency ═══
    public string $residency_status = 'Permanent';

    public function mount(): void
    {
        $this->loadRegions();
    }

    // ═══════════════════════════════════════════════════
    // ADDRESS CASCADING DROPDOWNS
    // ═══════════════════════════════════════════════════
    public function loadRegions(): void
    {
        $this->regions = Region::orderBy('name')->get(['id', 'name', 'code'])->map(fn ($r) => ['id' => $r->id, 'name' => $r->name, 'code' => $r->code])->all();
    }

    public function updatedRegionId(): void
    {
        $this->province_id = null;
        $this->city_id = null;
        $this->barangay_id = null;
        $this->provinces = $this->cities = $this->barangays = [];

        if ($this->region_id) {
            $this->provinces = Province::where('region_id', $this->region_id)
                ->orderBy('name')
                ->get(['id', 'name', 'code'])
                ->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'code' => $p->code])
                ->all();
        }
    }

    public function updatedProvinceId(): void
    {
        $this->city_id = null;
        $this->barangay_id = null;
        $this->cities = $this->barangays = [];

        if ($this->province_id) {
            $this->cities = City::where('province_id', $this->province_id)
                ->orderBy('name')
                ->get(['id', 'name', 'code'])
                ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'code' => $c->code])
                ->all();
        }
    }

    public function updatedCityId(): void
    {
        $this->barangay_id = null;
        $this->barangays = [];

        if ($this->city_id) {
            $this->barangays = Barangay::where('city_id', $this->city_id)
                ->orderBy('name')
                ->get(['id', 'name', 'code'])
                ->map(fn ($b) => ['id' => $b->id, 'name' => $b->name, 'code' => $b->code])
                ->all();
        }
    }

    public function getRegionsProperty(): array
    {
        return $this->regions ?? [];
    }

    public function getProvincesProperty(): array
    {
        return $this->provinces ?? [];
    }

    public function getCitiesProperty(): array
    {
        return $this->cities ?? [];
    }

    public function getBarangaysProperty(): array
    {
        return $this->barangays ?? [];
    }

    // ═══════════════════════════════════════════════════
    // OCCUPATION — cascading dropdown helpers
    // ═══════════════════════════════════════════════════
    public function updatedOccupationCategory(): void
    {
        $this->occupation_sub_category = null;
        $this->occupation_other_specify = null;
    }

    public function updatedOccupationSubCategory(): void
    {
        if ($this->occupation_sub_category !== 'Other (Specify)') {
            $this->occupation_other_specify = null;
        }
    }

    public function getOccupationSubCategoriesProperty(): array
    {
        if (!$this->occupation_category) return [];
        return config("occupations.{$this->occupation_category}", []);
    }

    // ═══════════════════════════════════════════════════
    // SAVE — transactional, secure, validated
    // ═══════════════════════════════════════════════════
    public function save()
    {
        $validated = $this->validate([
            // Personal
            'first_name'              => ['required', 'string', 'max:100'],
            'middle_name'             => ['nullable', 'string', 'max:100'],
            'last_name'               => ['required', 'string', 'max:100'],
            'suffix'                  => ['nullable', 'string', 'max:20'],
            'date_of_birth'           => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'place_of_birth'          => ['nullable', 'string', 'max:150'],
            'blood_type'              => ['nullable', Rule::in(['A+','A-','B+','B-','AB+','AB-','O+','O-'])],
            'religion'                => ['nullable', 'string', 'max:100'],
            'profile_photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

            // Gender
            'gender'                  => ['required', Rule::enum(Gender::class)],
            'gender_other'            => ['nullable', 'required_if:gender,' . Gender::OTHER->value, 'string', 'max:50'],

            // Civil Status
            'civil_status_id'         => ['nullable', 'exists:civil_statuses,id'],
            'civil_status_other'      => ['nullable', 'required_without:civil_status_id', 'string', 'max:100'],

            // Disability
            'disability_type_id'      => ['nullable', 'exists:disability_types,id'],
            'disability_description'  => ['nullable', 'string', 'max:500'],

            // Contact
            'mobile_number'           => $this->phMobileRule(),
            'email'                   => ['nullable', 'email:rfc,dns', 'max:150'],

            // Address (using yajra/laravel-address FKs)
            'street'                  => ['nullable', 'string', 'max:255'],
            'barangay_id'             => ['nullable', 'exists:barangays,id'],
            'city_id'                 => ['nullable', 'exists:cities,id'],
            'province_id'             => ['nullable', 'exists:provinces,id'],
            'region_id'               => ['nullable', 'exists:regions,id'],
            'postal_code'             => ['nullable', 'string', 'max:10'],

            // Socio-economic
            'educational_attainment'  => ['nullable', 'string', 'max:100'],
            'employment_status'       => ['nullable', 'string', 'max:50'],
            'occupation_category'     => ['nullable', 'string', 'max:100'],
            'occupation_sub_category' => ['nullable', 'string', 'max:150'],
            'occupation_other_specify'=> ['nullable', 'string', 'max:150'],
            'monthly_income_range'    => ['nullable', 'string', 'max:50'],

            // IDs
            'voter_id'                => ['nullable', 'string', 'max:50', 'unique:residents,voter_id'],
            'precinct_number'         => ['nullable', 'string', 'max:30'],
            'is_registered_voter'     => ['boolean'],
            'senior_citizen_id'       => ['nullable', 'string', 'max:50', 'unique:residents,senior_citizen_id'],
            'pwd_id'                  => ['nullable', 'string', 'max:50', 'unique:residents,pwd_id'],
            'is_solo_parent'          => ['boolean'],
            'is_4ps_beneficiary'      => ['boolean'],
            'ip_affiliation'          => ['nullable', 'string', 'max:100'],

            // Status
            'residency_status'        => ['required', Rule::enum(ResidencyStatus::class)],
        ], [
            'gender_other.required_if'           => 'Please specify your gender.',
            'civil_status_other.required_without'=> 'Please provide a civil status.',
            'disability_description.max'         => 'Description is too long (max 500 characters).',
        ]);

        // ── Handle profile photo (secure storage) ──
        if ($this->profile_photo) {
            $validated['profile_photo'] = $this->profile_photo->store('residents', 'public');
        }

        // ── Normalize phone ──
        $validated['mobile_number'] = $this->normalizePhPhone($this->mobile_number);

        // ── Strip "Other" text fields when not applicable ──
        if ($this->gender !== Gender::OTHER->value) {
            $validated['gender_other'] = null;
        }

        if ($this->civil_status_id) {
            $validated['civil_status_other'] = null;
        }

        if ($this->disability_type_id) {
            $validated['disability_description'] = null;
        }

        $validated['encoder_id'] = Auth::id();

        // ── Transaction: wrap in case related writes are added later ──
        DB::transaction(function () use ($validated) {
            Resident::create($validated);
        });

        session()->flash('success', 'Resident created successfully.');

        return $this->redirect(route('admin.residents_table'), navigate: true);
    }

    // ═══════════════════════════════════════════════════
    // RENDER — single query per lookup, active only
    // ═══════════════════════════════════════════════════
    public function render()
    {
        return $this->view([
            'genderOptions'      => Gender::options(),
            'residencyOptions'   => ResidencyStatus::options(),
            'civilStatuses'      => CivilStatus::query()
                                        ->active()
                                        ->orderBy('name')
                                        ->get(['id', 'name']),
            'disabilityTypes'    => DisabilityType::query()
                                        ->active()
                                        ->orderBy('name')
                                        ->get(['id', 'name']),
            'occupationConfig'   => config('occupations'),
            'incomeRanges'       => config('income_ranges'),
            'regions'            => $this->regions ?? [],
        ]);
    }
};