<!--profile-->
<div class="w-full max-w-5xl mx-auto space-y-6">
    <!-- Alerts -->
    <div class="mx-auto space-y-6 px-2">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">My profile</h1>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Your super admin account details.</p>
        </div>
        @if (session()->has('success'))
            <div wire:transition class="flex items-center gap-2.5 rounded-xl border border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/30 px-4 py-3 text-sm font-medium text-green-700 dark:text-green-400">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div wire:transition class="flex items-center gap-2.5 rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/30 px-4 py-3 text-sm font-medium text-red-700 dark:text-red-400">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Profile Header Card -->
    <div class="relative w-full bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-[#151C2C]">
            
            <!-- Cover Photo Area -->
            <div class="relative h-40 sm:h-48 md:h-56 bg-gradient-to-br from-blue-100 via-orange-50 to-rose-100 dark:from-gray-700 dark:via-gray-800 dark:to-gray-900">
                @if ($this->coverPhotoUrl)
                    <img src="{{ $this->coverPhotoUrl }}" alt="Cover Photo" class="w-full h-full object-cover">
                @else
                    <!-- Abstract Pattern for Default Cover -->
                    <div class="absolute inset-0 opacity-40" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;100&quot; height=&quot;100&quot; viewBox=&quot;0 0 100 100&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cpath d=&quot;M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z&quot; fill=&quot;%239C92AC&quot; fill-opacity=&quot;0.2&quot; fill-rule=&quot;evenodd&quot;/%3E%3C/svg%3E');"></div>
                @endif
                
                <!-- THE 3 DOTS BUTTON: Placed strictly inside the cover photo area, top right -->
                <div class="absolute top-4 right-4" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open"
                            class="p-2 bg-white/80 dark:bg-gray-800/80 hover:bg-white dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg transition backdrop-blur-sm shadow-sm border border-gray-200 dark:border-gray-700">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="5" r="1.5" />
                            <circle cx="12" cy="12" r="1.5" />
                            <circle cx="12" cy="19" r="1.5" />
                        </svg>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 py-1 z-50">
                        <label class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                            </svg>
                            Upload Cover
                            <input type="file" wire:model="newCoverPhoto" accept="image/*" class="hidden" @change="open = false">
                        </label>
                        @if ($this->coverPhotoUrl)
                            <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                            <button wire:click="removeCoverPhoto" @click="open = false"
                                    class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 w-full transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Remove Cover
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Loading State for Cover -->
                <div wire:loading wire:target="newCoverPhoto"
                     class="absolute inset-0 bg-black/20 dark:bg-black/40 flex items-center justify-center backdrop-blur-sm z-40">
                    <svg class="animate-spin h-8 w-8 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            </div>

            <!-- Profile Info (always in the white/dark card area) -->
            <div class="px-5 pb-6 sm:px-6">
                <!-- Avatar row + Edit button -->
                <div class="-mt-10 mb-4 flex items-end justify-between gap-3">
                    <!-- Avatar -->
                    <div class="relative shrink-0">
                        <img src="{{ $this->avatarUrl }}"
                             alt="{{ $user->name }}"
                             class="w-24 h-24 sm:w-32 sm:h-32 rounded-full border-4 border-white dark:border-gray-800 object-cover shadow-md bg-gray-200 dark:bg-gray-700">
                    </div>
                    
                    <!-- Name & Details -->
                    <div class="flex-1 min-w-0 sm:pb-1">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white truncate">{{ $user->name }}</h1>
                                <!-- Verified Badge -->
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.49 4.49 0 013.497-1.307zm7.007 6.387a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            
                            <!-- Edit Button: Placed next to name, on the right -->
                            <a href="{{ route('admin.update_profile') }}"
                               class="inline-flex items-center justify-center mt-2 gap-2 px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition text-sm font-medium shadow-sm shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                                Edit Profile
                            </a>
                        </div>
                        
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Administrator</p>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500 dark:text-gray-400">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $this->fullAddress ?? 'Location not set' }}
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                {{ $user->email }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Personal Information Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="px-6 sm:px-8 py-5 border-b border-gray-100 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Personal Information</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Details about your account and contact information.</p>
        </div>
        
        <div class="p-6 sm:p-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                <div class="space-y-1">
                    <span class="block text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Full Name</span>
                    <p class="text-base text-gray-900 dark:text-gray-100 font-medium">{{ $user->name }}</p>
                </div>
                <div class="space-y-1">
                    <span class="block text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Email Address</span>
                    <p class="text-base text-gray-900 dark:text-gray-100">{{ $user->email }}</p>
                </div>
                <div class="space-y-1">
                    <span class="block text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Phone Number</span>
                    <p class="text-base text-gray-900 dark:text-gray-100">{{ $user->phone ?? 'Not provided' }}</p>
                </div>
                <div class="space-y-1">
                    <span class="block text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Location</span>
                    <p class="text-base text-gray-900 dark:text-gray-100 break-words">{{ $this->fullAddress ?? 'Not provided' }}</p>
                </div>
                <div class="space-y-1">
                    <span class="block text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Member Since</span>
                    <p class="text-base text-gray-900 dark:text-gray-100">{{ $user->created_at?->format('M d, Y') }}</p>
                </div>
            </div>

            @if ($user->bio)
                <div class="mt-6 border-t border-slate-100 pt-6 dark:border-white/10">
                    <span class="block text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Bio</span>
                    <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $user->bio }}</p>
                </div>
            @endif
        </div>
    </div>
</div>