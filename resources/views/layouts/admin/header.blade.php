{{-- resources/views/layouts/barangay/header.blade.php --}}

<header class="bg-white border-b border-gray-200 h-[64px] flex items-center px-4 sm:px-6 gap-3 shrink-0 sticky top-0 z-30 shadow-sm">

    <!-- Sidebar toggle -->
    <button @click="toggleSidebar()"
            class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition shrink-0 focus:outline-none focus:ring-2 focus:ring-[#1E3A8A]">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <!-- Logo (mobile only — desktop shows it in the sidebar instead) -->
    <a href="" class="flex items-center gap-2 shrink-0 lg:hidden">
        <div class="w-8 h-8 rounded-lg bg-[#1E3A8A] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M13 21V11l6 2v8M9 9v.01M9 12v.01M9 15v.01"/>
            </svg>
        </div>
        <span class="font-bold text-sm text-gray-800 tracking-tight hidden sm:block">Barangay MS</span>
    </a>

    <!-- Search (desktop) -->
    <div class="hidden md:flex flex-1 items-center max-w-md ml-2">
        <div class="relative w-full">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" placeholder="Search residents, records..."
                   class="w-full pl-10 pr-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:bg-white focus:border-[#1E3A8A] focus:ring-2 focus:ring-[#1E3A8A]/20 transition placeholder-gray-400">
        </div>
    </div>

    <!-- Mobile search toggle -->
    <div x-data="{ mobileSearchOpen: false }" class="flex-1 flex items-center md:hidden">
        <button @click="mobileSearchOpen = !mobileSearchOpen"
                class="ml-auto p-2 rounded-lg text-gray-500 hover:text-[#1E3A8A] hover:bg-blue-50 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </button>

        <div x-show="mobileSearchOpen" x-cloak
             x-transition:enter="transition-all duration-150 ease-out"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="fixed inset-x-0 top-[64px] bg-white border-b border-gray-200 p-3 shadow-md z-20">
            <div class="relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" placeholder="Search residents, records..." autofocus
                       class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:outline-none focus:bg-white focus:border-[#1E3A8A] transition placeholder-gray-400">
            </div>
        </div>
    </div>

    <!-- Right side actions -->
    <div class="flex items-center gap-1.5 sm:gap-2 ml-auto shrink-0">

        <!-- Notifications -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                class="p-2 rounded-lg text-gray-500 hover:text-[#1E3A8A] hover:bg-blue-50 transition relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">3</span>
            </button>

            <div x-show="open" @click.away="open = false" x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-200 z-50 py-2 max-h-96 overflow-y-auto">
                <div class="px-4 py-2.5 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white">
                    <p class="text-sm font-semibold text-gray-700">Notifications</p>
                    <span class="text-xs text-[#1E3A8A] hover:underline cursor-pointer font-medium">Mark all read</span>
                </div>
                <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition">
                    <p class="text-sm font-medium text-gray-800">New certificate request submitted</p>
                    <p class="text-xs text-gray-500 mt-0.5">5 min ago</p>
                </div>
                <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition">
                    <p class="text-sm font-medium text-gray-800">New blotter report filed</p>
                    <p class="text-xs text-gray-500 mt-0.5">1 hour ago</p>
                </div>
                <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer transition">
                    <p class="text-sm font-medium text-gray-800">Resident record updated</p>
                    <p class="text-xs text-gray-500 mt-0.5">3 hours ago</p>
                </div>
                <div class="px-4 py-2.5 border-t border-gray-100 text-center">
                    <a href="#" class="text-xs text-[#1E3A8A] hover:underline font-medium">View all</a>
                </div>
            </div>
        </div>

        <!-- User profile -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-lg hover:bg-gray-100 transition">
                <div class="w-8 h-8 rounded-full bg-[#1E3A8A] flex items-center justify-center shrink-0 overflow-hidden border-2 border-blue-100">
                    @if(Auth::user()->avatar ?? null)
                        <img src="{{ Storage::url(Auth::user()->avatar) }}" class="w-full h-full object-cover" alt="{{ Auth::user()->name }}">
                    @else
                        <span class="text-xs font-bold text-white">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                    @endif
                </div>
                <span class="hidden sm:block text-sm font-medium text-gray-700 truncate max-w-[100px]">{{ Auth::user()->name ?? 'Admin' }}</span>
                <svg class="w-3.5 h-3.5 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="open" @click.away="open = false" x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-gray-200 z-50 py-1.5">
                <div class="px-4 py-3 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? '' }}</p>
                </div>
                <a href=""
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition font-medium">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile
                </a>
                <a href=""
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition font-medium">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Settings
                </a>
                <div class="border-t border-gray-100 my-1"></div>
                <form method="POST" action="">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>