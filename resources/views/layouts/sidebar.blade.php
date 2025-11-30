<aside class="hidden md:flex w-48 flex-col border-r border-white/10 bg-slate-950/80 backdrop-blur-xl">
    <div class="flex h-12 items-center gap-2 px-3 border-b border-white/5">
        <div class="h-8 w-8 rounded-xl bg-gradient-to-tr from-indigo-500 via-sky-500 to-emerald-400 flex items-center justify-center text-xs font-bold text-white shadow-lg shadow-sky-500/40">
            PA
        </div>
        <div class="leading-tight">
            <p class="text-[10px] font-semibold tracking-[0.18em] uppercase text-slate-500">Pencatatan</p>
            <p class="text-xs font-medium text-slate-100">SKPD Manager</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-2.5 py-3 space-y-4 text-[13px]">
        {{-- Group: Overview --}}
        <div>
            <p class="px-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500 mb-1.5">
                Overview
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('tables') }}"
                       class="group flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-slate-300 hover:bg-white/5 hover:text-white transition-colors duration-150">
                        {{-- Heroicon: Squares 2x2 --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4 text-slate-500 group-hover:text-indigo-400 transition-colors duration-150"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3.75 4.5h4.5v4.5h-4.5V4.5zM3.75 15h4.5v4.5h-4.5V15zM15 4.5h4.5v4.5H15V4.5zM15 15h4.5v4.5H15V15z" />
                        </svg>
                        <span class="flex-1">Dashboard Utama</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Group: Pencatatan --}}
        <div>
            <p class="px-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500 mb-1.5">
                Pencatatan
            </p>
            <ul class="space-y-1">
                @if (Auth::check() && Auth::user()->name === 'karyawan')
                    <li>
                        <a href="{{ route('tables') }}"
                           class="group flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-slate-300 hover:bg-white/5 hover:text-white transition-colors duration-150">
                            {{-- Heroicon: Clipboard Document List --}}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4 text-slate-500 group-hover:text-sky-400 transition-colors duration-150"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12.75h6M9 9.75h6M9 15.75h3M9 3.75h6a2.25 2.25 0 0 1 2.25 2.25v12a2.25 2.25 0 0 1-2.25 2.25H9A2.25 2.25 0 0 1 6.75 18V6A2.25 2.25 0 0 1 9 3.75z" />
                            </svg>
                            <span class="flex-1">Ringkasan Pencatatan</span>
                        </a>
                    </li>
                @endif
                @if (Auth::check() && Auth::user()->name === 'pengelola')
                    <li>
                        <a href="{{ route('pencatatan.tambah') }}"
                           class="group flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-slate-300 hover:bg-white/5 hover:text-white transition-colors duration-150">
                            {{-- Heroicon: Plus Circle --}}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4 text-slate-500 group-hover:text-emerald-400 transition-colors duration-150"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                            </svg>
                            <span class="flex-1">Tambah Dinas</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Group: Lainnya --}}
        <div>
            <p class="px-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500 mb-1.5">
                Lainnya
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('logout') }}"
                       class="group flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-slate-300 hover:bg-white/5 hover:text-white transition-colors duration-150">
                        {{-- Heroicon: Arrow Right Start On Rectangle --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4 text-slate-500 group-hover:text-rose-400 transition-colors duration-150"
                             fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h7.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                        </svg>
                        <span class="flex-1">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Bottom small footer --}}
    <div class="border-t border-white/5 px-4 py-3 text-[11px] text-slate-500">
        <span class="font-medium text-slate-300">PPLG 2024</span>
        <span class="mx-1 text-slate-600">•</span>
        <span>Ujikom Pencatatan</span>
    </div>
</aside>