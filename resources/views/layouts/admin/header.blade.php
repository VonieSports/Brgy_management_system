
<header
    x-data="{ searchOpen: false }"
    class="app-header sticky top-0 z-30 flex shrink-0 items-center gap-2 border-b border-[#1C2540] bg-[#0F1729] px-3 sm:gap-4 sm:px-6">

    {{-- ═══ Sidebar toggle (drawer on mobile, collapse on desktop) ═══ --}}
    <button type="button"
            @click="$dispatch('toggle-sidebar')"
            aria-label="Toggle sidebar"
            class="shrink-0 rounded-lg p-2.5 text-slate-300 transition hover:bg-[#1A2238] hover:text-white
                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E1526B]/70">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- ═══ Brand (small screens) / Search (tablet and up) ═══ --}}
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-bold uppercase tracking-wider text-white md:hidden">Brgy. Bagtic</p>

        <div class="relative hidden max-w-xl md:block">
            <input type="search"
                   aria-label="Search"
                   placeholder="Search..."
                   class="h-10 w-full rounded-lg border border-[#1C2540] bg-[#151D31] pl-4 pr-11
                          text-sm text-white placeholder-slate-400 transition
                          focus:border-[#3A5080] focus:outline-none focus:ring-2 focus:ring-[#E1526B]/30">
            <button type="button" aria-label="Submit search"
                    class="absolute right-1 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md
                           text-slate-300 transition hover:text-white">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ═══ Right side actions ═══ --}}
    <div class="flex shrink-0 items-center gap-1 sm:gap-2">

        {{-- Search button (mobile only) --}}
        <button type="button"
                @click="searchOpen = true; $nextTick(() => $refs.mobileSearch.focus())"
                aria-label="Open search"
                class="rounded-lg p-2.5 text-slate-300 transition hover:bg-[#1A2238] hover:text-white md:hidden
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E1526B]/70">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </button>

        {{-- Theme toggle --}}
        <button type="button"
                onclick="
                    const isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                "
                title="Toggle theme"
                aria-label="Toggle theme"
                class="rounded-lg p-2.5 text-slate-300 transition hover:bg-[#1A2238] hover:text-white
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E1526B]/70">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
        </button>

        {{-- Notifications --}}
        <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open"
                    aria-haspopup="true"
                    aria-label="Notifications"
                    class="relative rounded-lg p-2.5 text-slate-300 transition hover:bg-[#1A2238] hover:text-white
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E1526B]/70">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-red-500"></span>
            </button>

            {{-- Fixed full-width sheet on phones, anchored dropdown from sm up --}}
            <div x-show="open" @click.outside="open = false" x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="fixed inset-x-3 top-[4.5rem] z-50 max-h-[70vh] overflow-y-auto rounded-xl border border-[#1C2540] bg-[#151D31] py-2 shadow-2xl
                        sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80">
                <div class="flex items-center justify-between border-b border-[#1C2540] px-4 py-2.5">
                    <p class="text-sm font-semibold text-white">Notifications</p>
                    <span class="cursor-pointer text-xs font-medium text-[#7A9DFF] hover:underline">Mark all read</span>
                </div>
                <div class="cursor-pointer border-b border-[#1C2540] px-4 py-3 transition hover:bg-[#1A2238]">
                    <p class="text-sm font-medium text-white">New certificate request</p>
                    <p class="mt-0.5 text-xs text-slate-400">5 min ago</p>
                </div>
                <div class="cursor-pointer border-b border-[#1C2540] px-4 py-3 transition hover:bg-[#1A2238]">
                    <p class="text-sm font-medium text-white">New blotter report filed</p>
                    <p class="mt-0.5 text-xs text-slate-400">1 hour ago</p>
                </div>
                <div class="cursor-pointer px-4 py-3 transition hover:bg-[#1A2238]">
                    <p class="text-sm font-medium text-white">Resident record updated</p>
                    <p class="mt-0.5 text-xs text-slate-400">3 hours ago</p>
                </div>
                <div class="border-t border-[#1C2540] px-4 py-2.5 text-center">
                    <a href="#" class="text-xs font-medium text-[#7A9DFF] hover:underline">View all</a>
                </div>
            </div>
        </div>

        {{-- User dropdown --}}
        <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open"
                    aria-haspopup="true"
                    aria-label="Account menu"
                    class="flex items-center gap-2.5 rounded-lg py-1.5 pl-1.5 pr-1.5 transition hover:bg-[#1A2238] sm:pr-2.5
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E1526B]/70">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full
                            bg-gradient-to-br from-[#D64545] to-[#B02E2E] ring-2 ring-[#1C2540]">
                    @if(auth()->user()->avatar ?? null)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}"
                             class="h-full w-full object-cover" alt="">
                    @else
                        <span class="text-xs font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                    @endif
                </div>
                <span class="hidden max-w-[10rem] truncate text-sm font-medium text-white sm:block">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
                <svg class="hidden h-3.5 w-3.5 text-slate-300 sm:block"
                     fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="open" @click.outside="open = false" x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 z-50 mt-2 w-56 max-w-[calc(100vw-1.5rem)] rounded-xl border border-[#1C2540] bg-[#151D31] py-1.5 shadow-2xl">
                <div class="border-b border-[#1C2540] px-4 py-3">
                    <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="mt-0.5 truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                </div>

                <a href="{{ route('admin.profile') }}"
                   wire:navigate
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-200 transition hover:bg-[#1A2238] hover:text-white">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile
                </a>

                <div class="my-1 border-t border-[#1C2540]"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-red-400 transition hover:bg-[#2A1A1E]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ═══ Mobile search overlay (replaces the header row while open) ═══ --}}
    <div x-show="searchOpen" x-cloak
         @keydown.escape="searchOpen = false"
         class="absolute inset-0 z-10 flex items-center gap-2 bg-[#0F1729] px-3 md:hidden">
        <input x-ref="mobileSearch"
               type="search"
               aria-label="Search"
               placeholder="Search..."
               class="h-10 min-w-0 flex-1 rounded-lg border border-[#1C2540] bg-[#151D31] px-4
                      text-base text-white placeholder-slate-400
                      focus:border-[#3A5080] focus:outline-none focus:ring-2 focus:ring-[#E1526B]/30">
        <button type="button"
                @click="searchOpen = false"
                aria-label="Close search"
                class="shrink-0 rounded-lg p-2.5 text-slate-300 transition hover:bg-[#1A2238] hover:text-white">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</header>
<style>
    [x-cloak] { display: none !important; }

 
    .app-header { height: 64px; }
    @media (min-width: 1024px) { .app-header { height: 76px; } }
</style>
