

<div class="mx-auto p-6 space-y-8" x-data @click.outside="$wire.closeDropdown()">

    {{-- ═══ HEADER ═══ --}}
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Add New Resident</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1.5">Fill in the resident's information below.</p>
        </div>
        <a href="{{ route('admin.residents_table') }}" wire:navigate
           class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back
        </a>
    </div>

    <form wire:submit="save" class="space-y-8">

        {{-- ═══════════════════ PERSONAL INFORMATION ═══════════════════ --}}
        <div class="bg-white dark:bg-[#1C1F2A] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-8">
            <h3 class="font-bold text-gray-900 dark:text-white mb-6 pb-3 border-b border-gray-100 dark:border-gray-800">Personal Information</h3>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

                {{-- Photo --}}
                <div class="lg:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2.5">Photo</label>
                    <div class="relative w-full aspect-square rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-800 group">
                        @if($profile_photo)
                            <img src="{{ $profile_photo->temporaryUrl() }}" class="w-full h-full object-cover" alt="Preview">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        @endif
                        <label class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center cursor-pointer text-white text-xs font-semibold">
                            Upload Photo
                            <input type="file" wire:model="profile_photo" accept="image/jpeg,image/png" class="hidden">
                        </label>
                    </div>
                    @error('profile_photo') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                    <div wire:loading wire:target="profile_photo" class="text-xs text-blue-500 mt-2">Uploading...</div>
                </div>

                {{-- Fields --}}
                <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">First Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="first_name" autocomplete="given-name"
                            class="w-full px-4 py-3 rounded-lg border text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('first_name') border-red-400 @else border-gray-300 dark:border-gray-700 @enderror">
                        @error('first_name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Middle Name</label>
                        <input type="text" wire:model="middle_name"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="last_name" autocomplete="family-name"
                            class="w-full px-4 py-3 rounded-lg border text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('last_name') border-red-400 @else border-gray-300 dark:border-gray-700 @enderror">
                        @error('last_name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Suffix</label>
                        <input type="text" wire:model="suffix" placeholder="Jr., Sr., III"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Gender <span class="text-red-500">*</span></label>
                        <select wire:model.live="gender"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @foreach($genderOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('gender') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    @if($gender === \App\Enums\Gender::OTHER->value)
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Specify Gender <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="gender_other"
                                class="w-full px-4 py-3 rounded-lg border text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('gender_other') border-red-400 @else border-gray-300 dark:border-gray-700 @enderror">
                            @error('gender_other') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Date of Birth <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="date_of_birth" max="{{ now()->subDay()->format('Y-m-d') }}" min="1900-01-01"
                            class="w-full px-4 py-3 rounded-lg border text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('date_of_birth') border-red-400 @else border-gray-300 dark:border-gray-700 @enderror">
                        @error('date_of_birth') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Place of Birth</label>
                        <input type="text" wire:model="place_of_birth"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Blood Type</label>
                        <select wire:model="blood_type"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">—</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                <option value="{{ $bt }}">{{ $bt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Religion</label>
                        <input type="text" wire:model="religion"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    {{-- Civil Status --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Civil Status</label>
                        <select wire:model.live="civil_status_id"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">— Select —</option>
                            @foreach($civilStatuses as $cs)
                                <option value="{{ $cs->id }}">{{ $cs->name }}</option>
                            @endforeach
                        </select>
                        @error('civil_status_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    @if(!$civil_status_id)
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Specify Civil Status <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="civil_status_other" placeholder="e.g., Common-law"
                                class="w-full px-4 py-3 rounded-lg border text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('civil_status_other') border-red-400 @else border-gray-300 dark:border-gray-700 @enderror">
                            @error('civil_status_other') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Disability --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Disability Type</label>
                        <select wire:model.live="disability_type_id"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">— None —</option>
                            @foreach($disabilityTypes as $dt)
                                <option value="{{ $dt->id }}">{{ $dt->name }}</option>
                            @endforeach
                        </select>
                        @error('disability_type_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    @if($disability_type_id)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Description (optional)</label>
                            <textarea wire:model="disability_description" rows="2" maxlength="500"
                                placeholder="Additional details about the condition..."
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('disability_description') border-red-400 @enderror"></textarea>
                            @error('disability_description') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Residency Status --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Residency Status <span class="text-red-500">*</span></label>
                        <select wire:model="residency_status"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @foreach($residencyOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ CONTACT & ADDRESS ═══════════════════ --}}
        <div class="bg-white dark:bg-[#1C1F2A] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-8">
            <h3 class="font-bold text-gray-900 dark:text-white mb-6 pb-3 border-b border-gray-100 dark:border-gray-800">Contact & Address</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Mobile Number</label>
                    <input type="tel" wire:model.blur="mobile_number" placeholder="+63-9XX-XXX-XXXX" maxlength="17" autocomplete="tel"
                        class="w-full px-4 py-3 rounded-lg border text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('mobile_number') border-red-400 @else border-gray-300 dark:border-gray-700 @enderror">
                    @error('mobile_number') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input type="email" wire:model="email" autocomplete="email"
                        class="w-full px-4 py-3 rounded-lg border text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('email') border-red-400 @else border-gray-300 dark:border-gray-700 @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- ADDRESS DROPDOWNS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Region --}}
                <div class="relative">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Region <span class="text-red-500">*</span></label>
                    <button type="button" wire:click="toggleDropdown('region')"
                        class="w-full text-left pl-4 pr-10 py-3 rounded-lg border text-sm transition-all bg-white dark:bg-[#0F1117]
                            @error('region_code') border-red-400 dark:border-red-500 @else border-gray-300 dark:border-gray-700 @enderror
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                            {{ $region_code ? 'text-gray-900 dark:text-white' : 'text-gray-400 dark:text-gray-500' }}">
                        {{ $this->regionLabel }}
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none mt-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>

                    @if($open_dropdown === 'region')
                        <div wire:click.stop class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-[#1C1F2A] rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <div class="p-2 border-b border-gray-100 dark:border-gray-800 sticky top-0 bg-white dark:bg-[#1C1F2A] z-10">
                                <input type="text" wire:model.live.debounce.150ms="region_query" placeholder="Search region..." autofocus
                                    class="w-full px-3 py-2 rounded-md bg-gray-50 dark:bg-[#0A0D13] border border-gray-200 dark:border-gray-700 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse($this->filteredRegions as $region)
                                    <button type="button" wire:click="selectRegion('{{ $region['code'] }}')"
                                        class="w-full text-left px-4 py-2.5 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 transition
                                            {{ $region_code === $region['code'] ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">
                                        {{ $region['name'] }}
                                    </button>
                                @empty
                                    <div class="px-4 py-6 text-center text-sm text-gray-400">No results</div>
                                @endforelse
                            </div>
                        </div>
                    @endif
                    @error('region_code') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                {{-- Province --}}
                <div class="relative">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Province</label>
                    <button type="button" wire:click="{{ $region_code ? "toggleDropdown('province')" : '' }}" @disabled(!$region_code)
                        class="w-full text-left pl-4 pr-10 py-3 rounded-lg border text-sm transition-all bg-white dark:bg-[#0F1117] disabled:bg-gray-50 dark:disabled:bg-[#0A0D13] disabled:cursor-not-allowed
                            @error('province_code') border-red-400 dark:border-red-500 @else border-gray-300 dark:border-gray-700 @enderror
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                            {{ $province_code ? 'text-gray-900 dark:text-white' : 'text-gray-400 dark:text-gray-500' }}">
                        {{ $this->provinceLabel }}
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none mt-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>

                    @if($open_dropdown === 'province')
                        <div wire:click.stop class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-[#1C1F2A] rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <div class="p-2 border-b border-gray-100 dark:border-gray-800 sticky top-0 bg-white dark:bg-[#1C1F2A] z-10">
                                <input type="text" wire:model.live.debounce.150ms="province_query" placeholder="Search province..." autofocus
                                    class="w-full px-3 py-2 rounded-md bg-gray-50 dark:bg-[#0A0D13] border border-gray-200 dark:border-gray-700 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse($this->filteredProvinces as $province)
                                    <button type="button" wire:click="selectProvince('{{ $province['code'] }}')"
                                        class="w-full text-left px-4 py-2.5 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 transition
                                            {{ $province_code === $province['code'] ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">
                                        {{ $province['name'] }}
                                    </button>
                                @empty
                                    <div class="px-4 py-6 text-center text-sm text-gray-400">No results</div>
                                @endforelse
                            </div>
                        </div>
                    @endif
                </div>

                {{-- City --}}
                <div class="relative">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">City / Municipality <span class="text-red-500">*</span></label>
                    <button type="button" wire:click="{{ $province_code ? "toggleDropdown('city')" : '' }}" @disabled(!$province_code)
                        class="w-full text-left pl-4 pr-10 py-3 rounded-lg border text-sm transition-all bg-white dark:bg-[#0F1117] disabled:bg-gray-50 dark:disabled:bg-[#0A0D13] disabled:cursor-not-allowed
                            @error('city_municipality_code') border-red-400 dark:border-red-500 @else border-gray-300 dark:border-gray-700 @enderror
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                            {{ $city_municipality_code ? 'text-gray-900 dark:text-white' : 'text-gray-400 dark:text-gray-500' }}">
                        {{ $this->cityLabel }}
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none mt-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>

                    @if($open_dropdown === 'city')
                        <div wire:click.stop class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-[#1C1F2A] rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <div class="p-2 border-b border-gray-100 dark:border-gray-800 sticky top-0 bg-white dark:bg-[#1C1F2A] z-10">
                                <input type="text" wire:model.live.debounce.150ms="city_query" placeholder="Search city/municipality..." autofocus
                                    class="w-full px-3 py-2 rounded-md bg-gray-50 dark:bg-[#0A0D13] border border-gray-200 dark:border-gray-700 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse($this->filteredCities as $city)
                                    <button type="button" wire:click="selectCity('{{ $city['code'] }}')"
                                        class="w-full text-left px-4 py-2.5 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 transition
                                            {{ $city_municipality_code === $city['code'] ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">
                                        {{ $city['name'] }}
                                    </button>
                                @empty
                                    <div class="px-4 py-6 text-center text-sm text-gray-400">No results</div>
                                @endforelse
                            </div>
                        </div>
                    @endif
                    @error('city_municipality_code') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                {{-- Barangay --}}
                <div class="relative">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Barangay <span class="text-red-500">*</span></label>
                    <button type="button" wire:click="{{ $city_municipality_code ? "toggleDropdown('barangay')" : '' }}" @disabled(!$city_municipality_code)
                        class="w-full text-left pl-4 pr-10 py-3 rounded-lg border text-sm transition-all bg-white dark:bg-[#0F1117] disabled:bg-gray-50 dark:disabled:bg-[#0A0D13] disabled:cursor-not-allowed
                            @error('barangay_code') border-red-400 dark:border-red-500 @else border-gray-300 dark:border-gray-700 @enderror
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20
                            {{ $barangay_code ? 'text-gray-900 dark:text-white' : 'text-gray-400 dark:text-gray-500' }}">
                        {{ $this->barangayLabel }}
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none mt-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>

                    @if($open_dropdown === 'barangay')
                        <div wire:click.stop class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-[#1C1F2A] rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <div class="p-2 border-b border-gray-100 dark:border-gray-800 sticky top-0 bg-white dark:bg-[#1C1F2A] z-10">
                                <input type="text" wire:model.live.debounce.150ms="barangay_query" placeholder="Search barangay..." autofocus
                                    class="w-full px-3 py-2 rounded-md bg-gray-50 dark:bg-[#0A0D13] border border-gray-200 dark:border-gray-700 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse($this->filteredBarangays as $barangay)
                                    <button type="button" wire:click="selectBarangay('{{ $barangay['code'] }}')"
                                        class="w-full text-left px-4 py-2.5 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 transition
                                            {{ $barangay_code === $barangay['code'] ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">
                                        {{ $barangay['name'] }}
                                    </button>
                                @empty
                                    <div class="px-4 py-6 text-center text-sm text-gray-400">No results</div>
                                @endforelse
                            </div>
                        </div>
                    @endif
                    @error('barangay_code') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                {{-- Street --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Street Address</label>
                    <input type="text" wire:model="street_address" placeholder="House no., street, subdivision, purok"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Postal --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Postal Code</label>
                    <input type="text" wire:model="postal_code" maxlength="10"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
        </div>

        {{-- ═══════════════════ SOCIO-ECONOMIC ═══════════════════ --}}
        <div class="bg-white dark:bg-[#1C1F2A] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-8">
            <h3 class="font-bold text-gray-900 dark:text-white mb-6 pb-3 border-b border-gray-100 dark:border-gray-800">Socio-Economic Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Educational Attainment</label>
                    <select wire:model="educational_attainment"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">—</option>
                        @foreach(['No Formal Education','Elementary Level','Elementary Graduate','High School Level','High School Graduate','Vocational','College Level','College Graduate','Post Graduate'] as $edu)
                            <option value="{{ $edu }}">{{ $edu }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Employment Status</label>
                    <select wire:model="employment_status"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">—</option>
                        @foreach(['Employed','Self-Employed','Unemployed','Student','Retired','OFW'] as $es)
                            <option value="{{ $es }}">{{ $es }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Occupation --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Occupation Category</label>
                    <select wire:model.live="occupation_category"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">—</option>
                        @foreach($occupationConfig as $category => $subs)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                @if($occupation_category && $occupation_category !== 'Other')
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Specific Occupation</label>
                        <select wire:model.live="occupation_sub_category"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">—</option>
                            @foreach($this->occupationSubCategories as $sub)
                                <option value="{{ $sub }}">{{ $sub }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($occupation_category === 'Other' || $occupation_sub_category === 'Other (Specify)')
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Please specify occupation</label>
                        <input type="text" wire:model="occupation_other_specify"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Monthly Income Range</label>
                    <select wire:model="monthly_income_range"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">—</option>
                        @foreach($incomeRanges as $range)
                            <option value="{{ $range }}">{{ $range }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ GOVERNMENT IDs ═══════════════════ --}}
        <div class="bg-white dark:bg-[#1C1F2A] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-8">
            <h3 class="font-bold text-gray-900 dark:text-white mb-6 pb-3 border-b border-gray-100 dark:border-gray-800">Government IDs & Status Flags</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Voter ID</label>
                    <input type="text" wire:model="voter_id"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('voter_id') border-red-400 @enderror">
                    @error('voter_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Precinct Number</label>
                    <input type="text" wire:model="precinct_number"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Senior Citizen ID</label>
                    <input type="text" wire:model="senior_citizen_id"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('senior_citizen_id') border-red-400 @enderror">
                    @error('senior_citizen_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">PWD ID</label>
                    <input type="text" wire:model="pwd_id"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 @error('pwd_id') border-red-400 @enderror">
                    @error('pwd_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">IP Affiliation</label>
                    <input type="text" wire:model="ip_affiliation" placeholder="e.g., Ati, Aeta, Igorot"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 text-sm bg-white dark:bg-[#0F1117] dark:text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="is_registered_voter"
                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Registered Voter</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="is_solo_parent"
                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Solo Parent</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="is_4ps_beneficiary"
                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">4Ps Beneficiary</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- ═══ SUBMIT ═══ --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.residents_table') }}" wire:navigate
               class="px-6 py-3.5 rounded-lg border border-gray-300 dark:border-gray-700 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                Cancel
            </a>
            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3.5 rounded-lg text-sm font-semibold transition disabled:opacity-50 shadow-sm">
                <span wire:loading.remove wire:target="save">Save Resident</span>
                <span wire:loading wire:target="save">Saving...</span>
            </button>
        </div>
    </form>
</div>