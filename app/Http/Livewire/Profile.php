<?php

use App\Models\Region;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.admin')] class extends Component
{
    public string $name = '';
    public ?string $email = '';
    public ?string $phone_number = '';
    public ?string $street = null;
    public ?string $barangay = null;
    public ?string $city = null;
    public ?string $province = null;
    public ?string $region = null;
    public ?string $avatar = null;
    public string $role = '';

    public function mount(): void
    {
        $user = Auth::user();

        $this->name           = $user->name;
        $this->email          = $user->email;
        $this->phone_number   = $user->phone_number;
        $this->street         = $user->street;
        $this->barangay       = $user->barangay?->name;
        $this->city           = $user->city?->name;
        $this->province       = $user->province?->name;
        $this->region         = $user->region?->name;
        $this->avatar         = $user->avatar;
        $this->role           = $user->role->label();
    }

    public function render()
    {
        return view('livewire.profile');
    }
};