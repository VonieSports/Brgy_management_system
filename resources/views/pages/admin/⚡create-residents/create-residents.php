<?php

use App\Enums\Gender;
use App\Enums\ResidencyStatus;
use App\Models\CivilStatus;
use App\Models\DisabilityType;
use App\Models\PsgcBarangay;
use App\Models\PsgcCityMunicipality;
use App\Models\PsgcProvince;
use App\Models\PsgcRegion;
use App\Models\Resident;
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

    // ═══ Address (PSGC) ═══
    public ?string $region_code = null;
    public ?string $province_code = null;
    public ?string $city_municipality_code = null;
    public ?string $barangay_code = null;
    public ?string $street_address = null;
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

    // ═══ Dropdown state ═══
    public ?string $open_dropdown = null;
    public string $region_query = '';
    public string $province_query = '';
    public string $city_query = '';
    public string $barangay_query = '';

    public array $regions = [];
    public array $provinces = [];
    public array $cities = [];
    public array $barangays = [];

    public function mount(): void
    {
        $this->loadRegions();
    }

    // ═══════════════════════════════════════════════════
    // DROPDOWN HANDLERS
    // ═══════════════════════════════════════════════════
    public function toggleDropdown(string $name): void
    {
        $this->open_dropdown = ($this->open_dropdown === $name) ? null : $name;
        if ($this->open_dropdown === $name) {
            match ($name) {
                'region'   => $this->region_query = '',
                'province' => $this->province_query = '',
                'city'     => $this->city_query = '',
                'barangay' => $this->barangay_query = '',
            };
        }
    }

    public function closeDropdown(): void
    {
        $this->open_dropdown = null;
    }

    public function selectRegion(string $code): void
    {
        $this->region_code = $code;
        $this->province_code = $this->city_municipality_code = $this->barangay_code = null;
        $this->provinces = $this->cities = $this->barangays = [];
        $this->region_query = $this->province_query = $this->city_query = $this->barangay_query = '';
        $this->open_dropdown = null;
        $this->loadProvinces();
    }

    public function selectProvince(string $code): void
    {
        $this->province_code = $code;
        $this->city_municipality_code = $this->barangay_code = null;
        $this->cities = $this->barangays = [];
        $this->province_query = $this->city_query = $this->barangay_query = '';
        $this->open_dropdown = null;
        $this->loadCities();
    }

    public function selectCity(string $code): void
    {
        $this->city_municipality_code = $code;
        $this->barangay_code = null;
        $this->barangays = [];
        $this->city_query = $this->barangay_query = '';
        $this->open_dropdown = null;
        $this->loadBarangays();
    }

    public function selectBarangay(string $code): void
    {
        $this->barangay_code = $code;
        $this->barangay_query = '';
        $this->open_dropdown = null;
    }

    // ═══════════════════════════════════════════════════
    // LABELS & FILTERED LISTS
    // ═══════════════════════════════════════════════════
    public function getRegionLabelProperty(): string
    {
        return $this->label($this->regions, $this->region_code, 'Select Region');
    }

    public function getProvinceLabelProperty(): string
    {
        return $this->label($this->provinces, $this->province_code, $this->region_code ? 'Select Province' : 'Select region first');
    }

    public function getCityLabelProperty(): string
    {
        return $this->label($this->cities, $this->city_municipality_code, $this->province_code ? 'Select City / Municipality' : 'Select province first');
    }

    public function getBarangayLabelProperty(): string
    {
        return $this->label($this->barangays, $this->barangay_code, $this->city_municipality_code ? 'Select Barangay' : 'Select city first');
    }

    private function label(array $list, ?string $code, string $fallback): string
    {
        if (!$code) return $fallback;
        foreach ($list as $item) {
            if ($item['code'] === $code) return $item['name'];
        }
        return $fallback;
    }

    public function getFilteredRegionsProperty(): array
    {
        return $this->filter($this->regions, $this->region_query);
    }

    public function getFilteredProvincesProperty(): array
    {
        return $this->filter($this->provinces, $this->province_query);
    }

    public function getFilteredCitiesProperty(): array
    {
        return $this->filter($this->cities, $this->city_query);
    }

    public function getFilteredBarangaysProperty(): array
    {
        return $this->filter($this->barangays, $this->barangay_query);
    }

    private function filter(array $list, string $query): array
    {
        if ($query === '') return $list;
        $needle = mb_strtolower($query);
        return array_values(array_filter($list, fn ($i) => str_contains(mb_strtolower($i['name']), $needle)));
    }

    // ═══════════════════════════════════════════════════
    // LOADERS — eager-loaded, minimal columns
    // ═══════════════════════════════════════════════════
    private function loadRegions(): void
    {
        $this->regions = PsgcRegion::query()
            ->orderBy('name')
            ->get(['code', 'name'])
            ->map(fn ($r) => ['code' => $r->code, 'name' => $r->name])
            ->all();
    }

    private function loadProvinces(): void
    {
        if (!$this->region_code) {
            $this->provinces = [];
            return;
        }

        $this->provinces = PsgcProvince::query()
            ->where('region_code', $this->region_code)
            ->orderBy('name')
            ->get(['code', 'name'])
            ->map(fn ($p) => ['code' => $p->code, 'name' => $p->name])
            ->all();
    }

    private function loadCities(): void
    {
        if (!$this->province_code) {
            $this->cities = [];
            return;
        }

        $this->cities = PsgcCityMunicipality::query()
            ->where('province_code', $this->province_code)
            ->orderBy('name')
            ->get(['code', 'name'])
            ->map(fn ($c) => ['code' => $c->code, 'name' => $c->name])
            ->all();
    }

    private function loadBarangays(): void
    {
        if (!$this->city_municipality_code) {
            $this->barangays = [];
            return;
        }

        $this->barangays = PsgcBarangay::query()
            ->where('city_municipality_code', $this->city_municipality_code)
            ->orderBy('name')
            ->get(['code', 'name'])
            ->map(fn ($b) => ['code' => $b->code, 'name' => $b->name])
            ->all();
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

            // Address
            'region_code'             => ['required', 'exists:psgc_regions,code'],
            'province_code'           => ['nullable', 'exists:psgc_provinces,code'],
            'city_municipality_code'  => ['required', 'exists:psgc_city_municipalities,code'],
            'barangay_code'           => ['required', 'exists:psgc_barangays,code'],
            'street_address'          => ['nullable', 'string', 'max:255'],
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
            'region_code.required'               => 'Please select a region.',
            'city_municipality_code.required'    => 'Please select a city/municipality.',
            'barangay_code.required'             => 'Please select a barangay.',
        ]);

        // ── Integrity guard: barangay must belong to city ──
        if ($this->barangay_code && $this->city_municipality_code) {
            $valid = PsgcBarangay::query()
                ->where('code', $this->barangay_code)
                ->where('city_municipality_code', $this->city_municipality_code)
                ->exists();

            if (!$valid) {
                $this->addError('barangay_code', 'The selected barangay does not belong to the chosen city.');
                return;
            }
        }

        // ── Integrity guard: city must belong to province/region ──
        if ($this->city_municipality_code && $this->province_code) {
            $valid = PsgcCityMunicipality::query()
                ->where('code', $this->city_municipality_code)
                ->where('province_code', $this->province_code)
                ->exists();

            if (!$valid) {
                $this->addError('city_municipality_code', 'The selected city does not belong to the chosen province.');
                return;
            }
        }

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
        ]);
    }
};
?>