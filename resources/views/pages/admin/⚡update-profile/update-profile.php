<?php
//update profile
use Livewire\Attributes\Computed;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use App\Traits\HandlesPhone;

new #[Layout('layouts.admin')] class extends Component
{
    use WithFileUploads, HandlesPhone;

    public $user_name;
    public $user_gender; 
    public $user_birthdate; 
    public $user_email;
    public $user_phone;
    public $user_address;          
    public ?string $user_street = null;
    public ?int $user_region_id = null;
    public ?int $user_province_id = null;
    public ?int $user_city_id = null;
    public ?int $user_barangay_id = null;
    public $user_bio;
    public $current_password;
    public $new_password;
    public $new_password_confirmation;
    public $avatar;
    public $cover_photo;
    public $existing_avatar;
    public $existing_cover_photo;

    public $user;

    private const INDEPENDENT_CITIES = ['18302' => '18045'];

    private const HUC_CITY_CODES = ['18045' => ['1830200000']];

    public function mount()
    {
        $this->user = Auth::user();

        $this->user_name = $this->user->name;
        $this->user_email = $this->user->email;
        $this->user_phone = $this->formatPhoneForDisplay($this->user->phone);
        $this->user_address = $this->user->address;
        $this->user_street = $this->user->street;
        $this->user_region_id = $this->user->region_id ? (int) $this->user->region_id : null;
        $this->user_province_id = $this->user->province_id ? (int) $this->user->province_id : null;
        $this->user_city_id = $this->user->city_id ? (int) $this->user->city_id : null;
        $this->user_barangay_id = $this->user->barangay_id ? (int) $this->user->barangay_id : null;
        $this->existing_avatar = $this->user->avatar;
    }

    #[Computed]
    public function regions()
    {
        return DB::table('regions')->orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function provinces()
    {
        if (! $this->user_region_id) return collect();

        return DB::table('provinces')
            ->join('regions', 'regions.region_id', '=', 'provinces.region_id')
            ->where('regions.id', $this->user_region_id)
            ->whereNotIn('provinces.province_id', array_keys(self::INDEPENDENT_CITIES))
            ->orderBy('provinces.name')
            ->get(['provinces.id', 'provinces.name']);
    }

    #[Computed]
    public function cities()
    {
        if (! $this->user_province_id) return collect();

        $province = DB::table('provinces')->where('id', $this->user_province_id)->first(['province_id']);
        if (! $province) return collect();

        $hucCodes = self::HUC_CITY_CODES[$province->province_id] ?? [];

        return DB::table('cities')
            ->where(function ($q) use ($province, $hucCodes) {
                $q->where('province_id', $province->province_id);
                if ($hucCodes) {
                    $q->orWhereIn('code', $hucCodes);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    #[Computed]
    public function barangays()
    {
        if (! $this->user_city_id) return collect();

        $city = DB::table('cities')->where('id', $this->user_city_id)->first(['city_id']);
        if (! $city) return collect();

        return DB::table('barangays')
            ->where('city_id', $city->city_id)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function updatedUserRegionId(): void
    {
        $this->user_province_id = null;
        $this->user_city_id     = null;
        $this->user_barangay_id = null;
        unset($this->provinces, $this->cities, $this->barangays);
    }

    public function updatedUserProvinceId(): void
    {
        $this->user_city_id     = null;
        $this->user_barangay_id = null;
        unset($this->cities, $this->barangays);
    }

    public function updatedUserCityId(): void
    {
        $this->user_barangay_id = null;
        unset($this->barangays);
    }

    /** Each chosen level must really belong to the level above it (the browser can send anything). */
    protected function addressChainIsValid(): bool
    {
        $checks = [
            'user_province_id' => [$this->user_province_id, $this->user_region_id,   $this->provinces,  'province', 'region'],
            'user_city_id'     => [$this->user_city_id,     $this->user_province_id, $this->cities,     'city / municipality', 'province'],
            'user_barangay_id' => [$this->user_barangay_id, $this->user_city_id,     $this->barangays,  'barangay', 'city / municipality'],
        ];

        foreach ($checks as $field => [$child, $parent, $list, $childLabel, $parentLabel]) {
            if ($child && (! $parent || ! $list->contains('id', $child))) {
                $this->addError($field, "The selected {$childLabel} does not belong to the selected {$parentLabel}.");
                return false;
            }
        }

        return true;
    }

    protected function buildAddress(): ?string
    {
        $picked = $this->user_street || $this->user_region_id || $this->user_province_id || $this->user_city_id || $this->user_barangay_id;

        if (! $picked) {
            $hadStructured = $this->user->region_id || $this->user->province_id || $this->user->city_id || $this->user->barangay_id || $this->user->street;

            return $hadStructured ? null : ($this->user->address ?: null);
        }

        $pick = fn ($list, ?int $id) => $id ? $list->firstWhere('id', $id)?->name : null;

        return collect([
            $this->user_street,
            $pick($this->barangays, $this->user_barangay_id),
            $pick($this->cities, $this->user_city_id),
            $pick($this->provinces, $this->user_province_id),
            $pick($this->regions, $this->user_region_id),
        ])->filter()->implode(', ') ?: null;
    }

    protected function rules()
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        $rules = [
            'user_name' => 'required|string|max:255',
            'user_email' => "required|email|unique:users,email,{$user->id}",
            'user_phone' => [
                'nullable',
                'string',
                'regex:/^(09\d{9}|\+639\d{9})$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'user_street' => 'nullable|string|max:255',
            'user_region_id' => 'nullable|integer|exists:regions,id',
            'user_province_id' => 'nullable|integer|exists:provinces,id',
            'user_city_id' => 'nullable|integer|exists:cities,id',
            'user_barangay_id' => 'nullable|integer|exists:barangays,id',
            'avatar' => 'nullable|image|max:2048',
            'current_password' => 'nullable|required_with:new_password|current_password',
            'new_password' => 'nullable|min:8|confirmed',
        ];

        return $rules;
    }

    protected function messages()
    {
        return [
            'avatar.image' => 'Profile photo must be an image file.',
            'avatar.max' => 'Profile photo must not exceed 2MB.',
            'user_phone.regex' => 'Please enter a valid mobile number ',
            'user_phone.unique' => 'This phone number is already registered to another account.',
            'tenant_phone.regex' => 'Please enter a valid mobile number (e.g., 09171234567 or +639171234567).',
        ];
    }

    public function updatedUserPhone($value)
    {
        $clean = preg_replace('/[^\d+]/', '', (string) $value);
        $this->user_phone = $clean === '' ? null : $clean;
    }

    public function updatedAvatar()
    {
        $this->validateOnly('avatar');

        try {
            if ($this->existing_avatar) {
                Storage::disk('public')->delete($this->existing_avatar);
            }

            $avatarPath = $this->avatar->store('avatars', 'public');
            $this->user->update(['avatar' => $avatarPath]);
            $this->existing_avatar = $avatarPath;
            $this->avatar = null;

            $this->user = Auth::user();

            session()->flash('success', 'Profile photo updated successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to upload profile photo.');
        }
    }

    public function updateProfile()
    {
        $this->user_street = $this->user_street !== null ? (trim(strip_tags($this->user_street)) ?: null) : null;

        $this->validate();

        if (! $this->addressChainIsValid()) {
            return;
        }

        $addressString = $this->buildAddress();

        DB::transaction(function () use ($addressString) {
            $user = Auth::user();

            $user->update([
                'name' => $this->user_name,
                'email' => $this->user_email,
                'phone' => $this->formatPhoneForDb($this->user_phone),
                'street' => $this->user_street,
                'region_id' => $this->user_region_id,
                'province_id' => $this->user_province_id,
                'city_id' => $this->user_city_id,
                'barangay_id' => $this->user_barangay_id,
            ]);

            if ($this->new_password) {
                $user->update(['password' => Hash::make($this->new_password)]);
            }

        });

        session()->flash('success', 'Profile updated successfully!');

        $this->redirectRoute('admin.profile', navigate: true);
    }

    public function removeAvatar()
    {
        if ($this->user->avatar) {
            Storage::disk('public')->delete($this->user->avatar);
            $this->user->update(['avatar' => null]);
            $this->existing_avatar = null;
            
            $this->user = Auth::user();
            
            session()->flash('success', 'Profile photo removed successfully!');
        }
    }

    public function removeCoverPhoto()
    {
        if ($this->user->cover_photo) {
            Storage::disk('public')->delete($this->user->cover_photo);
            $this->user->update(['cover_photo' => null]);
            $this->existing_cover_photo = null;
            
            $this->user = Auth::user();
            
            session()->flash('success', 'Cover photo removed successfully!');
        }
    }
};