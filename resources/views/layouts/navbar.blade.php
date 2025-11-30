<nav class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
        {{-- Left: Brand / Title --}}
        <div class="flex items-center gap-2">
            <div class="h-8 w-8 rounded-xl bg-gradient-to-tr from-indigo-500 via-sky-500 to-emerald-400 flex items-center justify-center text-xs font-bold text-white shadow-lg shadow-sky-500/40">
                PA
            </div>
            <div class="leading-tight">
                <p class="text-[10px] font-semibold tracking-[0.18em] uppercase text-slate-500">Pencatatan</p>
                <p class="text-sm font-medium text-slate-100">
                    @yield('page_title', 'Dashboard SKPD')
                </p>
            </div>
        </div>

        {{-- Right: User info --}}
        <div class="flex items-center gap-3 text-xs">
            <div class="hidden sm:flex flex-col items-end leading-tight">
                <span class="text-[11px] text-slate-400">Logged in as</span>
                <span class="text-xs font-medium text-slate-100">
                    @if (Auth::check())
                        {{ Auth::user()->name }}
                    @else
                        Guest
                    @endif
                </span>
            </div>
            <div class="flex flex-col items-end gap-0.5">
                <a href="#" class="text-[11px] text-slate-300 hover:text-slate-100 transition">Profile</a>
                <a href="{{ url('/sesi/logout') }}" class="text-[11px] text-rose-300 hover:text-rose-200 transition">Logout</a>
            </div>
        </div>
    </div>
</nav>