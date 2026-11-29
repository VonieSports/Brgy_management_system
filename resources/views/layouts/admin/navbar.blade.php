@props([
    'context' => 'admin',
    'title'   => 'Panel',
])

@php
    $groups = \App\Support\Navbar::build($context);

    // Visual styling only. Layout, width and collapse behaviour live in the <style> block below
    // (plain CSS), so they never depend on which Tailwind classes happen to be compiled.
    $itemBase = 'sb-link group relative flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2.5 '
              . 'text-[15px] font-medium leading-5 transition-colors duration-150 '
              . 'focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E1526B]/70';
    $itemIdle = 'text-slate-300 hover:bg-[#18223B] hover:text-white';
    $itemOn   = 'bg-[#1F2C4D] font-semibold text-white '
              . 'before:absolute before:bottom-2 before:left-0 before:top-2 before:w-1 before:rounded-r-full before:bg-[#E1526B]';

    $renderIcon = function (string $paths, bool $active) {
        $classes = 'h-5 w-5 shrink-0 transition-colors '
            . ($active ? 'text-[#FF8FA3]' : 'text-slate-400 group-hover:text-white');

        $html = '<svg class="' . $classes . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">';
        foreach (explode('|', $paths) as $d) {
            $html .= '<path stroke-linecap="round" stroke-linejoin="round" d="' . e($d) . '"/>';
        }
        $html .= '</svg>';
        return $html;
    };

    $settingsActive = request()->routeIs('admin.settings.*');
@endphp

{{-- Runs before the sidebar is painted: puts the saved collapsed/expanded state on <html>,
     so the very first frame (and every wire:navigate page) already has the right width. --}}
<script>
    (function () {
        try {
            document.documentElement.dataset.sidebar =
                localStorage.getItem('sidebar-collapsed') === '1' ? 'collapsed' : 'expanded';
        } catch (e) {
            document.documentElement.dataset.sidebar = 'expanded';
        }
    })();
</script>

<style>
    [x-cloak] { display: none !important; }

    #app-sidebar {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #0F1729;
        border-right: 1px solid #1C2540;
    }
    #app-sidebar .sb-brand { height: 64px; }
    #app-sidebar .sb-sep { display: none; }

    /* ── Mobile / tablet: off-canvas drawer ── */
    @media (max-width: 1023.98px) {
        #app-sidebar {
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 50;
            width: 280px;
            max-width: 85vw;
            transform: translateX(-100%);
            transition: transform .2s ease;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, .5);
        }
        #app-sidebar.sb-open { transform: translateX(0); }
    }

    /* ── Desktop: sticky column, collapsible to an icon rail ── */
    @media (min-width: 1024px) {
        #app-sidebar {
            position: sticky;
            top: 0;
            z-index: 40;
            height: 100vh;
            flex-shrink: 0;
            width: 272px;
        }
        #app-sidebar .sb-brand { height: 76px; padding-left: 20px; padding-right: 20px; }
        #app-sidebar .sb-close { display: none; }
        /* Animate only while the user is toggling, never on page load */
        #app-sidebar.sb-animate { transition: width .2s ease; }

        html[data-sidebar="collapsed"] #app-sidebar { width: 80px; }
        html[data-sidebar="collapsed"] #app-sidebar .sb-hide { display: none !important; }
        html[data-sidebar="collapsed"] #app-sidebar .sb-sep { display: block; }
        html[data-sidebar="collapsed"] #app-sidebar .sb-brand { justify-content: center; padding-left: 0; padding-right: 0; }
        html[data-sidebar="collapsed"] #app-sidebar .sb-link {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }
        html[data-sidebar="collapsed"] #app-sidebar .sb-dot { display: block; }
    }
    #app-sidebar .sb-dot { display: none; }

    @media (prefers-reduced-motion: reduce) {
        #app-sidebar, #app-sidebar.sb-animate { transition: none !important; }
    }
</style>

{{--
    display: contents lets the backdrop be a sibling of the sidebar (a fixed element inside a
    transformed parent would be positioned against that parent) while sharing one Alpine scope.
--}}
<div
    x-data="{
        open: false,
        animating: false,
        isDesktop: window.innerWidth >= 1024,
        init() {
            /* Restore the menu scroll position so it does not jump to the top on every page. */
            try { this.$refs.nav.scrollTop = parseInt(sessionStorage.getItem('sidebar-scroll') || '0', 10); } catch (e) {}
        },
        toggle() {
            if (this.isDesktop) {
                const next = document.documentElement.dataset.sidebar === 'collapsed' ? 'expanded' : 'collapsed';
                this.animating = true;
                document.documentElement.dataset.sidebar = next;
                try { localStorage.setItem('sidebar-collapsed', next === 'collapsed' ? '1' : '0'); } catch (e) {}
                setTimeout(() => { this.animating = false; }, 250);
            } else {
                this.open = !this.open;
            }
        }
    }"
    x-effect="document.body.classList.toggle('overflow-hidden', open && !isDesktop)"
    @toggle-sidebar.window="toggle()"
    @keydown.escape.window="open = false"
    @resize.window.debounce.100ms="isDesktop = window.innerWidth >= 1024; if (isDesktop) open = false"
    class="contents">

    {{-- ═══ Backdrop (mobile drawer only) ═══ --}}
    <div x-show="open" x-cloak
         x-transition.opacity
         @click="open = false"
         class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"
         aria-hidden="true"></div>

    <aside
        id="app-sidebar"
        aria-label="Main navigation"
        :inert="!isDesktop && !open"
        :class="{ 'sb-open': open, 'sb-animate': animating }">

        {{-- ═══ Logo / Brand ═══ --}}
        <div class="sb-brand flex shrink-0 items-center justify-between gap-2 border-b border-[#1C2540] px-4">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white ring-2 ring-[#2A3B5C]">
                    <img src="{{ Storage::url('image/brgymanagementlogo.jpg') }}"
                         alt="Logo"
                         class="h-full w-full object-cover">
                </div>

                <div class="sb-hide min-w-0 leading-tight">
                    <p class="truncate text-sm font-extrabold uppercase tracking-wider text-white">Brgy. Bagtic</p>
                    <p class="mt-0.5 truncate text-[11px] tracking-wide text-slate-400">Management System</p>
                </div>
            </div>

            {{-- Close (mobile only) --}}
            <button type="button" @click="open = false" aria-label="Close sidebar"
                    class="sb-close shrink-0 rounded-lg p-2 text-slate-300 transition hover:bg-[#1A2238] hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- ═══ Navigation ═══ --}}
        <nav x-ref="nav"
             @scroll.passive.debounce.100ms="try { sessionStorage.setItem('sidebar-scroll', $el.scrollTop); } catch (e) {}"
             class="min-h-0 flex-1 overflow-y-auto px-3 py-4
                    [&::-webkit-scrollbar]:w-1
                    [&::-webkit-scrollbar-thumb]:rounded-full
                    [&::-webkit-scrollbar-thumb]:bg-[#2A3B5C]">

            @foreach($groups as $group)
                @php $groupLabel = $group['label'] ?? ($loop->first ? 'Main Menu' : null); @endphp

                <div class="{{ $loop->first ? '' : 'mt-5' }}">
                    @if($groupLabel)
                        <p class="sb-hide mb-2 select-none px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">
                            {{ $groupLabel }}
                        </p>
                    @endif

                    @unless($loop->first)
                        <div class="sb-sep mx-3 mb-3 border-t border-[#24304D]"></div>
                    @endunless

                    <div class="space-y-1">
                        @foreach($group['items'] as $item)
                            @php $active = ! empty($item['active']); @endphp

                            <a href="{{ $item['url'] }}"
                               wire:navigate
                               title="{{ $item['label'] }}"
                               @if($active) aria-current="page" @endif
                               @click="if (!isDesktop) open = false"
                               class="{{ $itemBase }} {{ $active ? $itemOn : $itemIdle }}">

                                @if(! empty($item['icon']))
                                    {!! $renderIcon($item['icon'], $active) !!}
                                @endif

                                <span class="sb-hide flex-1 truncate">{{ $item['label'] }}</span>

                                @if(! empty($item['badge']))
                                    <span class="sb-hide ml-auto rounded px-2 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white {{ $item['badge_color'] ?? 'bg-gray-500' }}">
                                        {{ $item['badge'] }}
                                    </span>
                                    {{-- Collapsed rail: a dot so the badge is not lost --}}
                                    <span class="sb-dot absolute right-2.5 top-2 h-2.5 w-2.5 rounded-full ring-2 ring-[#0F1729] {{ $item['badge_color'] ?? 'bg-gray-500' }}"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- ═══ Footer (Settings + Logout) ═══ --}}
        <div class="shrink-0 space-y-1 border-t border-[#1C2540] px-3 py-3">

            <a href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}"
               @if(Route::has('admin.settings.index')) wire:navigate @endif
               title="Settings"
               @if($settingsActive) aria-current="page" @endif
               @click="if (!isDesktop) open = false"
               class="{{ $itemBase }} {{ $settingsActive ? $itemOn : $itemIdle }}">
                <svg class="h-5 w-5 shrink-0 transition-colors {{ $settingsActive ? 'text-[#FF8FA3]' : 'text-slate-400 group-hover:text-white' }}"
                     fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="sb-hide truncate">Settings</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="contents">
                @csrf
                <button type="submit"
                        title="Logout"
                        class="{{ $itemBase }} {{ $itemIdle }} w-full">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 transition-colors group-hover:text-white"
                         fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="sb-hide truncate">Logout</span>
                </button>
            </form>
        </div>
    </aside>
</div>