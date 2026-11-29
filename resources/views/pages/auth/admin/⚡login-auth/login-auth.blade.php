<div class="relative min-h-screen bg-white dark:bg-[#0F1117] transition-colors overflow-hidden">

    {{-- Desktop column order (plain CSS, so it works without rebuilding Tailwind) --}}
    <style>
        @media (min-width: 1024px) {
            .login-logo { order: 1; }
            .login-form { order: 2; }
        }
        [x-cloak] { display: none !important; }
    </style>

    {{-- ══════════════ TOP-RIGHT CONTROL PILL ══════════════ --}}
    <div class="absolute top-6 right-6 z-50 flex items-center gap-2.5 px-4 py-2 rounded-full bg-[#1E1E2F] shadow-lg">

        <span class="text-[13px] font-semibold text-white/95 tracking-wide">Mode</span>

        {{-- Theme toggle --}}
        <button
            type="button"
            onclick="
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            "
            class="w-7 h-7 rounded-full flex items-center justify-center text-white/80 hover:text-white transition"
            title="Toggle theme">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
        </button>
    </div>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-6 py-20">
        <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 items-center gap-12 lg:gap-20">

            {{-- ── FORM (first on mobile, right on desktop) ── --}}
            <div class="login-form mx-auto w-full max-w-md lg:order-2 lg:mx-0 lg:pl-4">

                <h1 class="text-[26px] sm:text-[30px] font-extrabold text-center text-gray-900 dark:text-white mb-9 tracking-tight">
                    Admin Portal
                </h1>

                <form wire:submit="login" class="space-y-6">

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-900 dark:text-gray-100 mb-2">
                            Email
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500 pointer-events-none">
                                <svg class="w-4.5 h-4.5" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input
                                id="email"
                                type="email"
                                wire:model="email"
                                maxlength="255"
                                placeholder="enter your email"
                                autocomplete="email"
                                autofocus
                                class="w-full pl-11 pr-4 py-3.5 bg-[#F2F2F2] dark:bg-[#1C1F2A] border border-gray-300 rounded-lg  text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500
                                       focus:outline-none focus:ring-1 focus:ring-[#1E1E2F] dark:focus:ring-white transition">
                        </div>

                        @error('email')
                            <p class="mt-2 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-900 dark:text-gray-100 mb-2">
                            Password
                        </label>

                        <div class="relative" x-data="{ show: false }">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500 pointer-events-none">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </span>
                            <input
                                id="password"
                                type="password"
                                x-bind:type="show ? 'text' : 'password'"
                                maxlength="255"
                                wire:model="password"
                                placeholder="••••••••"
                                autocomplete="current-password"
                                class="w-full pl-11 pr-12 py-3.5 bg-[#F2F2F2] dark:bg-[#1C1F2A] border border-gray-300 rounded-lg text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500
                                       focus:outline-none focus:ring-2 focus:ring-[#1E1E2F] dark:focus:ring-white transition">

                            <button
                                type="button"
                                x-on:click="show = !show"
                                tabindex="-1"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition"
                                x-bind:title="show ? 'Hide password' : 'Show password'">
                                <svg x-show="show" x-cloak width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                <svg x-show="!show" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                            </button>
                        </div>

                        @error('password')
                            <p class="mt-2 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Log in --}}
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="login"
                        class="w-full py-3.5 bg-[#1E1E2F] dark:bg-white hover:bg-black dark:hover:bg-gray-200
                               text-white dark:text-[#1E1E2F] font-semibold text-sm rounded-lg transition
                               disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="login">Log in</span>
                        <span wire:loading wire:target="login">Signing in...</span>
                    </button>

                    {{-- Tagline --}}
                    <div class="pt-5 text-center">
                        <p class="text-[12px] text-gray-600 dark:text-gray-400 leading-[1.5]">
                            You don't have to see the whole staircase, just take<br>
                            the first step.
                        </p>
                        <div class="mt-3 mx-auto w-64 border-t border-gray-500 dark:border-gray-600"></div>
                    </div>

                </form>
            </div>

            {{-- ── LOGO (below the form on mobile, left on desktop) ── --}}
            <div class="login-logo flex items-center justify-center lg:order-1">
                <img
                    src="{{ Storage::url('image/brgymanagementlogo.jpg') }}"
                    alt="Barangay Logo"
                    class="w-[240px] h-[240px] sm:w-[320px] sm:h-[320px] lg:w-[420px] lg:h-[420px]
                           rounded-full object-cover
                           shadow-[0_20px_60px_-15px_rgba(0,0,0,0.35)]
                           select-none"
                    draggable="false">
            </div>
        </div>
    </div>

    {{-- ══════════════ BOTTOM WAVES ══════════════ --}}
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none z-0" aria-hidden="true">
        <svg viewBox="0 0 1440 320" preserveAspectRatio="none" class="w-full h-40 sm:h-56 lg:h-64 block">
            <path fill="currentColor"
                  class="text-[#B8B8B8] dark:text-[#2A2F3D]"
                  d="M0,224L60,213.3C120,203,240,181,360,186.7C480,192,600,224,720,229.3C840,235,960,213,1080,197.3C1200,181,1320,171,1380,165.3L1440,160L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"/>
            <path fill="currentColor"
                  class="text-[#8A8A8A] dark:text-[#1C2231]"
                  d="M0,288L80,282.7C160,277,320,267,480,272C640,277,800,299,960,293.3C1120,288,1280,256,1360,240L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z"/>
        </svg>
    </div>
</div>