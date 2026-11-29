<?php

use App\Enums\ResidencyStatus;
use App\Models\Resident;
use App\Models\Region;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] class extends Component
{
    use WithPagination;

    // ═══ URL-persisted filters (shareable, back-button friendly) ═══
    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'status', history: true)]
    public string $filter_status = '';

    #[Url(as: 'region', history: true)]
    public string $filter_region = '';

    #[Url(as: 'province', history: true)]
    public string $filter_province = '';

    #[Url(as: 'city', history: true)]
    public string $filter_city = '';

    #[Url(as: 'barangay', history: true)]
    public string $filter_barangay = '';

    #[Url(as: 'per', history: true)]
    public int $per_page = 15;

    // ═══ Dropdown data ═══
    public array $regions = [];
    public array $provinces = [];
    public array $cities = [];
    public array $barangays = [];

    public function mount(): void
    {
        $this->loadRegions();

        if ($this->filter_region)   $this->loadProvinces();
        if ($this->filter_province) $this->loadCities();
        if ($this->filter_city)     $this->loadBarangays();
    }

    // ═══════════════════════════════════════════════════
    // ADDRESS CASCADING FILTERS
    // ═══════════════════════════════════════════════════
    public function loadRegions(): void
    {
        $this->regions = Region::orderBy('name')->get(['id', 'name'])->map(fn ($r) => ['id' => $r->id, 'name' => $r->name])->all();
    }

    public function loadProvinces(): void
    {
        if (!$this->filter_region) { $this->provinces = []; return; }

        $this->provinces = Province::where('region_id', $this->filter_region)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($p) => ['id' => $p->id, 'name' => $p->name])
            ->all();
    }

    public function loadCities(): void
    {
        if (!$this->filter_province) { $this->cities = []; return; }

        $this->cities = City::where('province_id', $this->filter_province)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])
            ->all();
    }

    public function loadBarangays(): void
    {
        if (!$this->filter_city) { $this->barangays = []; return; }

        $this->barangays = Barangay::where('city_id', $this->filter_city)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($b) => ['id' => $b->id, 'name' => $b->name])
            ->all();
    }

    public function updatedFilterRegion(): void
    {
        $this->filter_province = '';
        $this->filter_city = '';
        $this->filter_barangay = '';
        $this->provinces = $this->cities = $this->barangays = [];
        $this->resetPage();

        if ($this->filter_region) $this->loadProvinces();
    }

    public function updatedFilterProvince(): void
    {
        $this->filter_city = '';
        $this->filter_barangay = '';
        $this->cities = $this->barangays = [];
        $this->resetPage();

        if ($this->filter_province) $this->loadCities();
    }

    public function updatedFilterCity(): void
    {
        $this->filter_barangay = '';
        $this->barangays = [];
        $this->resetPage();

        if ($this->filter_city) $this->loadBarangays();
    }

    public function updatedFilterBarangay(): void { $this->resetPage(); }
    public function updatedSearch(): void         { $this->resetPage(); }
    public function updatedFilterStatus(): void   { $this->resetPage(); }
    public function updatedPerPage(): void        { $this->resetPage(); }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->filter_status = '';
        $this->filter_region = '';
        $this->filter_province = '';
        $this->filter_city = '';
        $this->filter_barangay = '';
        $this->provinces = $this->cities = $this->barangays = [];
        $this->resetPage();
    }

    // ═══════════════════════════════════════════════════
    // RENDER — eager loaded, no N+1
    // ═══════════════════════════════════════════════════
    public function render()
    {
        $residents = Resident::query()
            ->with([
                'barangay:id,name',
                'city:id,name',
                'province:id,name',
                'region:id,name',
            ])
            ->select([
                'id',
                'first_name', 'middle_name', 'last_name', 'suffix',
                'gender', 'gender_other',
                'date_of_birth',
                'mobile_number', 'email',
                'profile_photo',
                'barangay_id', 'city_id', 'province_id', 'region_id',
                'residency_status',
                'created_at',
            ])
            ->search($this->search)
            ->when($this->filter_status,     fn ($q) => $q->where('residency_status', $this->filter_status))
            ->when($this->filter_barangay,   fn ($q) => $q->where('barangay_id', $this->filter_barangay))
            ->when($this->filter_city,       fn ($q) => $q->where('city_id', $this->filter_city))
            ->when($this->filter_province,   fn ($q) => $q->where('province_id', $this->filter_province))
            ->when($this->filter_region,     fn ($q) => $q->where('region_id', $this->filter_region))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate($this->per_page);

        // Stats — one query per status (indexed), cached per request
        $stats = once(fn () => [
            'total'     => Resident::count(),
            'permanent' => Resident::where('residency_status', ResidencyStatus::PERMANENT->value)->count(),
            'transient' => Resident::where('residency_status', ResidencyStatus::TRANSIENT->value)->count(),
            'moved_out' => Resident::where('residency_status', ResidencyStatus::MOVED_OUT->value)->count(),
        ]);

        return $this->view([
            'residents'         => $residents,
            'stats'             => $stats,
            'residencyOptions'  => ResidencyStatus::options(),
            'regions'           => $this->regions,
            'provinces'         => $this->provinces,
            'cities'            => $this->cities,
            'barangays'         => $this->barangays,
        ]);
    }
};