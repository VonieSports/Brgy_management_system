<?php
//profile
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] class extends Component
{
    use WithFileUploads;

    public $user;
    public $showCoverMenu = false;
    public $newCoverPhoto;

    public function mount()
    {
        $this->user = Auth::user();
    }

    #[Computed]
    public function coverPhotoUrl()
    {
        return $this->user->cover_photo ? Storage::url($this->user->cover_photo) : null;
    }

    #[Computed]
    public function avatarUrl()
    {
        if ($this->user->avatar) {
            return Storage::url($this->user->avatar);
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->user->name) . '&background=1E7A4A&color=fff&size=128';
    }

    #[Computed]
    public function fullAddress(): ?string
    {
        $names = DB::table('users')
            ->leftJoin('barangays', 'barangays.id', '=', 'users.barangay_id')
            ->leftJoin('cities', 'cities.id', '=', 'users.city_id')
            ->leftJoin('provinces', 'provinces.id', '=', 'users.province_id')
            ->leftJoin('regions', 'regions.id', '=', 'users.region_id')
            ->where('users.id', $this->user->id)
            ->first([
                'users.street',
                'barangays.name as barangay',
                'cities.name as city',
                'provinces.name as province',
                'regions.name as region',
            ]);

        $parts = $names
            ? collect([$names->street, $names->barangay, $names->city, $names->province, $names->region])
                ->map(fn ($v) => trim((string) $v))->filter()
            : collect();

        return $parts->isNotEmpty() ? $parts->implode(', ') : ($this->user->address ?: null);
    }

    public function updatedNewCoverPhoto()
    {
        $this->validate([
            'newCoverPhoto' => 'image|max:5120',
        ]);

        try {
            if ($this->user->cover_photo) {
                Storage::disk('public')->delete($this->user->cover_photo);
            }

            $path = $this->newCoverPhoto->store('cover_photos', 'public');
            $this->user->update(['cover_photo' => $path]);

            $this->user->refresh();
            $this->newCoverPhoto = null;
            $this->showCoverMenu = false;

            session()->flash('success', 'Cover photo updated successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to upload cover photo.');
        }
    }

    public function removeCoverPhoto()
    {
        if ($this->user->cover_photo) {
            Storage::disk('public')->delete($this->user->cover_photo);
            $this->user->update(['cover_photo' => null]);
            $this->user->refresh();
            $this->showCoverMenu = false;

            session()->flash('success', 'Cover photo removed successfully!');
        }
    }
};