<?php

use App\Models\Region;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use App\Traits\HandlePhone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] class extends Component
{
    use WithFileUploads, HandlePhone;

    public string $name = '';
    public ?string $email = '';
    public ?string $phone_number = '';

    // ═══ Address (using yajra/laravel-address) ═══
    public ?string $street = null;
    public ?int $barangay_id = null;
    public ?int $city_id = null;
    public ?int $province_id = null;
    public ?int $region_id = null;

    public ?string $existingAvatar = null;
    public $avatar = null;

    public string $password = '';
    public string $password_confirmation = '';

    // ═══ Dropdown data ═══
    public array $regions = [];
    public array $provinces = [];
    public array $cities = [];
    public array $barangays = [];

    public function mount(): void
    {
        $user = Auth::user();

        $this->name           = $user->name;
        $this->email          = $user->email;
        $this->phone_number   = $this->formatForInput($user->phone_number);
        $this->street         = $user->street;
        $this->barangay_id    = $user->barangay_id;
        $this->city_id        = $user->city_id;
        $this->province_id    = $user->province_id;
        $this->region_id      = $user->region_id;
        $this->existingAvatar = $user->avatar;

        $this->loadRegions();

        if ($this->region_id)   $this->loadProvinces();
        if ($this->province_id) $this->loadCities();
        if ($this->city_id)     $this->loadBarangays();
    }

    // ═══════════════════════════════════════════════════
    // ADDRESS CASCADING DROPDOWNS
    // ═══════════════════════════════════════════════════
    public function loadRegions(): void
    {
        $this->regions = Region::orderBy('name')->get(['id', 'name', 'code'])->map(fn ($r) => ['id' => $r->id, 'name' => $r->name, 'code' => $r->code])->all();
    }

    public function loadProvinces(): void
    {
        if (!$this->region_id) { $this->provinces = []; return; }

        $this->provinces = Province::where('region_id', $this->region_id)
            ->orderBy('name')
            ->get(['id', 'name', 'code'])
            ->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'code' => $p->code])
            ->all();
    }

    public function loadCities(): void
    {
        if (!$this->province_id) { $this->cities = []; return; }

        $this->cities = City::where('province_id', $this->province_id)
            ->orderBy('name')
            ->get(['id', 'name', 'code'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'code' => $c->code])
            ->all();
    }

    public function loadBarangays(): void
    {
        if (!$this->city_id) { $this->barangays = []; return; }

        $this->barangays = Barangay::where('city_id', $this->city_id)
            ->orderBy('name')
            ->get(['id', 'name', 'code'])
            ->map(fn ($b) => ['id' => $b->id, 'name' => $b->name, 'code' => $b->code])
            ->all();
    }

    public function updatedRegionId(): void
    {
        $this->province_id = null;
        $this->city_id = null;
        $this->barangay_id = null;
        $this->provinces = $this->cities = $this->barangays = [];

        if ($this->region_id) {
            $this->loadProvinces();
        }
    }

    public function updatedProvinceId(): void
    {
        $this->city_id = null;
        $this->barangay_id = null;
        $this->cities = $this->barangays = [];

        if ($this->province_id) {
            $this->loadCities();
        }
    }

    public function updatedCityId(): void
    {
        $this->barangay_id = null;
        $this->barangays = [];

        if ($this->city_id) {
            $this->loadBarangays();
        }
    }

    public function updatedAvatar(): void
    {
        if (!$this->avatar instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            return;
        }

        $this->validate([
            'avatar' => ['required', Rule::file()->types(['png', 'jpg', 'jpeg'])->max(2048)],
        ]);

        $user = Auth::user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $permanentPath = $this->avatar->store('avatars', 'public');
        $user->update(['avatar' => $permanentPath]);

        $this->existingAvatar = $permanentPath;
        $this->avatar = null;
    }

    public function updateProfile()
    {
        $validated = $this->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'email'                   => ['required', 'email', Rule::unique('users', 'email')->ignore(Auth::id())],
            'phone_number'            => $this->phMobileRule(),
            'street'                  => ['nullable', 'string', 'max:255'],
            'barangay_id'             => ['nullable', 'exists:barangays,id'],
            'city_id'                 => ['nullable', 'exists:cities,id'],
            'province_id'             => ['nullable', 'exists:provinces,id'],
            'region_id'               => ['nullable', 'exists:regions,id'],
        ]);

        $validated['phone_number'] = $this->normalizePhPhone($validated['phone_number']);

        Auth::user()->update($validated);

        session()->flash('success', 'Profile updated successfully.');

        return $this->redirect(route('admin.profile'), navigate: true);
    }

    public function updatePassword(): void
    {
        $this->validate(['password' => ['required', 'string', 'min:8', 'confirmed']]);
        Auth::user()->update(['password' => bcrypt($this->password)]);
        $this->reset('password', 'password_confirmation');
        session()->flash('password_success', 'Password changed successfully.');
    }

    private function formatForInput(?string $phone): string
    {
        if (!$phone) return '';
        $local = $this->toLocalPhFormat($phone);
        if (!preg_match('/^09\d{9}$/', $local)) return $phone;

        return '+63-' . substr($local, 1, 3) . '-' . substr($local, 4, 3) . '-' . substr($local, 7, 4);
    }

    public function render()
    {
        return $this->view([
            'regions'    => $this->regions ?? [],
            'provinces'  => $this->provinces ?? [],
            'cities'     => $this->cities ?? [],
            'barangays'  => $this->barangays ?? [],
        ]);
    }
};