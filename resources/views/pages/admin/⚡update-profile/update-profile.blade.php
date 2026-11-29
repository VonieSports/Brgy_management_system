<!--update profile-->
<div class="w-full max-w-5xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700">
        <!-- Header -->
        <div class="bg-[#111827] dark:bg-gray-900 px-4 sm:px-6 py-4 sm:py-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-xl sm:text-2xl font-semibold text-white">Edit Profile</h1>
                    <p class="text-white/80 text-xs sm:text-sm mt-0.5">Update your personal information and profile photo</p>
                </div>
                <a href="{{ route('admin.profile') }}" 
                   class="text-white/80 hover:text-white transition flex items-center gap-1.5 text-sm font-medium self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Profile
                </a>
            </div>
        </div>

        <div class="p-4 sm:p-6">
            <!-- Success Message -->
            @if (session()->has('success'))
                <div wire:transition class="mb-4 sm:mb-5 p-3 sm:p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-xl text-sm flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit="updateProfile">
                <!-- Avatar Section -->
                <div class="mb-8 bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="relative px-4 sm:px-6 pb-6">
                        <div class="flex flex-col sm:flex-row items-center sm:items-end -mt-12 sm:-mt-16 mb-4">
                            <div class="relative group">
                                <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full overflow-hidden border-4 border-white dark:border-gray-800 bg-gray-100 dark:bg-gray-700 shadow-lg">
                                    @if($avatar)
                                        <img src="{{ $avatar->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($existing_avatar)
                                        <img src="{{ Storage::url($existing_avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-emerald-100 dark:bg-emerald-900/50">
                                            <span class="text-3xl sm:text-4xl font-bold text-[#1E7A4A] dark:text-[#22995B]">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <label class="absolute inset-0 rounded-full bg-black/0 hover:bg-black/40 transition-all duration-300 cursor-pointer flex items-center justify-center">
                                    <div class="opacity-0 group-hover:opacity-100 transition-all duration-300">
                                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-2">
                                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <input type="file" wire:model="avatar" accept="image/*" class="hidden">
                                </label>

                                @if($existing_avatar)
                                    <button type="button" 
                                            wire:click="removeAvatar" 
                                            class="absolute -top-1 -right-1 p-1.5 bg-red-500 hover:bg-red-600 text-white rounded-full transition shadow-md">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            <div class="sm:ml-6 mt-4 sm:mt-0 text-center sm:text-left flex-1">
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $user->name }}</h2>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Click on the avatar to upload a new photo</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column: Personal Information -->
                    <div class="space-y-6">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#1E7A4A] dark:text-[#22995B]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Personal Information
                        </h2>
                        <div class="space-y-4">
                            <!-- Full Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="user_name" 
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm">
                                @error('user_name') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email <span class="text-red-500">*</span></label>
                                <input type="email" wire:model="user_email" 
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm">
                                @error('user_email') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Phone</label>
                                <input 
                                    type="tel" 
                                    inputmode="tel"
                                    wire:model.blur="user_phone" 
                                    placeholder="09XXXXXXXXX"
                                    class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm">
                                
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1.5 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Must start with 09 or +639, followed by 9 digits.
                                </p>
                                @error('user_phone') <span class="text-red-500 dark:text-red-400 text-sm mt-1.5 block flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    {{ $message }}
                                </span> @enderror
                            </div>

                            <!-- Address Section -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Address</label>

                                @if ($user->address && ! $user_region_id)
                                    <p class="mb-3 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 px-3 py-2 text-xs text-gray-600 dark:text-gray-400">
                                        Current: {{ $user->address }}. Pick your address below to replace it, or leave these empty to keep it.
                                    </p>
                                @endif

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- Region -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Region</label>
                                        <select wire:model.live="user_region_id"
                                                class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm disabled:opacity-60 disabled:bg-gray-100 dark:disabled:bg-gray-800">
                                            <option value="">Select region</option>
                                            @foreach($this->regions as $row)
                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('user_region_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Province -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Province</label>
                                        <select wire:model.live="user_province_id" @disabled(!$user_region_id)
                                                class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm disabled:opacity-60 disabled:bg-gray-100 dark:disabled:bg-gray-800">
                                            <option value="">Select province</option>
                                            @foreach($this->provinces as $row)
                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('user_province_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- City/Municipality -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">City / Municipality</label>
                                        <select wire:model.live="user_city_id" @disabled(!$user_province_id)
                                                class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm disabled:opacity-60 disabled:bg-gray-100 dark:disabled:bg-gray-800">
                                            <option value="">Select city / municipality</option>
                                            @foreach($this->cities as $row)
                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('user_city_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Barangay -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Barangay</label>
                                        <select wire:model.live="user_barangay_id" @disabled(!$user_city_id)
                                                class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm disabled:opacity-60 disabled:bg-gray-100 dark:disabled:bg-gray-800">
                                            <option value="">Select barangay</option>
                                            @foreach($this->barangays as $row)
                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('user_barangay_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Street -->
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Street (optional)</label>
                                        <input type="text" wire:model.blur="user_street" placeholder="e.g. 5th Ave, Block 1" maxlength="255"
                                               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm disabled:opacity-60 disabled:bg-gray-100 dark:disabled:bg-gray-800">
                                        @error('user_street') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Change Password -->
                    <div class="space-y-6">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#1E7A4A] dark:text-[#22995B]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Change Password
                        </h2>
                        <div class="space-y-4">
                            <!-- Current Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Current Password</label>
                                <input type="password" wire:model="current_password" 
                                       placeholder="Enter current password"
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm">
                                @error('current_password') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- New Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">New Password</label>
                                <input type="password" wire:model="new_password" 
                                       placeholder="Enter new password"
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm">
                                @error('new_password') <span class="text-red-500 dark:text-red-400 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Confirm New Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Confirm New Password</label>
                                <input type="password" wire:model="new_password_confirmation" 
                                       placeholder="Confirm new password"
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:border-[#1E7A4A] dark:focus:border-[#22995B] focus:ring-2 focus:ring-[#1E7A4A]/20 dark:focus:ring-[#22995B]/20 transition px-3 sm:px-4 py-2 sm:py-2.5 text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:items-center gap-3 mt-8 pt-5 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('admin.profile') }}" 
                       class="w-full sm:w-auto text-center px-5 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition text-sm font-medium">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="w-full sm:w-auto px-8 py-2.5 bg-[#1E7A4A] dark:bg-[#22995B] text-white rounded-lg hover:bg-[#16653D] dark:hover:bg-[#1E7A4A] transition text-sm font-medium shadow-sm hover:shadow-md data-loading:opacity-50 data-loading:cursor-wait"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Save Changes</span>
                        <span wire:loading>Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>