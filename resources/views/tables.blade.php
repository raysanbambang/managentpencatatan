@extends('layouts.app')

@section('title', 'Tabel Pencatatan')
@section('page_title', 'Tabel Pencatatan')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Data</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-slate-50">
                Daftar SKPD & Status Dokumen
            </h1>
            <p class="mt-1 text-sm text-slate-400 max-w-xl">
                Pantau status pengumpulan dokumen dari setiap SKPD dalam satu tampilan.
            </p>
        </div>
        <div class="flex items-center gap-3">
            @if (Auth::check() && Auth::user()->name === 'pengelola')
                <a href="{{ route('pencatatan.tambah') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-500 px-3 py-1.5 text-xs font-medium text-white shadow-lg shadow-indigo-500/40 hover:bg-indigo-400 hover:shadow-indigo-400/50 transition-all duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Dinas
                </a>
            @endif
        </div>
    </div>

    {{-- Table Card --}}
    <div class="rounded-2xl border border-white/10 bg-slate-900/80 shadow-[0_24px_80px_rgba(15,23,42,0.90)] backdrop-blur-xl">
        <div class="flex items-center justify-between px-4 py-3 sm:px-6 border-b border-white/5">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-sky-500/20 text-sky-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4.5 6.75h15m-15 4.5h15m-15 4.5H12" />
                    </svg>
                </span>
                <p class="text-xs font-medium tracking-[0.18em] uppercase text-slate-400">
                    Tabel Pencatatan
                </p>
            </div>
            <span class="text-[11px] text-slate-500">
                Total SKPD: <span class="text-slate-200 font-semibold">{{ $skpd->count() }}</span>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-200">
                <thead class="bg-slate-900/80 border-b border-white/10">
                    <tr class="text-xs uppercase tracking-[0.16em] text-slate-400">
                        <th class="px-4 py-2.5 text-left">No</th>
                        <th class="px-4 py-2.5 text-left">Dinas</th>
                        <th class="px-4 py-2.5 text-left">Alamat</th>
                        <th class="px-4 py-2.5 text-left">Status</th>
                        <th class="px-4 py-2.5 text-left">Keterangan</th>
                        <th class="px-4 py-2.5 text-left">Tanggal</th>
                        <th class="px-4 py-2.5 text-left">Tahun</th>
                        <th class="px-4 py-2.5 text-left">Dokumen</th>
                        @if (Auth::check() && Auth::user()->name === 'karyawan')
                            <th class="px-4 py-2.5 text-left">Input</th>
                            <th class="px-4 py-2.5 text-left">Update</th>
                        @endif
                        <th class="px-4 py-2.5 text-left">Kontak</th>
                        @if (Auth::check() && Auth::user()->name === 'pengelola')
                            <th class="px-4 py-2.5 text-left">Hapus</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($skpd as $no => $item)
                        <tr class="hover:bg-slate-900/70 transition-colors duration-100">
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $no + 1 }}</td>
                            <td class="px-4 py-3 font-medium text-slate-50">
                                {{ $item->nama_skpd }}
                            </td>
                            <td class="px-4 py-3 text-slate-300">
                                {{ $item->alamat_skpd }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $status = $item->data?->status_pengumpulan;
                                @endphp
                                @if ($status === 'sudah')
                                    <span class="inline-flex items-center rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-medium text-emerald-300">
                                        <span class="mr-1 h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Sudah
                                    </span>
                                @elseif ($status === 'sedang_dikerjakan')
                                    <span class="inline-flex items-center rounded-full bg-amber-500/15 px-2.5 py-0.5 text-[11px] font-medium text-amber-300">
                                        <span class="mr-1 h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                        Sedang dikerjakan
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-rose-500/15 px-2.5 py-0.5 text-[11px] font-medium text-rose-300">
                                        <span class="mr-1 h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-300">
                                {{ $item->data?->keterangan_pengumpulan ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-300">
                                {{ $item->data?->tanggal_pengumpulan ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-300">
                                {{ $item->data?->tahun_pengumpulan ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($item->data?->file)
                                    <a href="{{ asset('file/' . $item->data->file) }}"
                                       class="inline-flex items-center gap-1 text-sky-300 hover:text-sky-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                             fill="none" viewBox="0 0 24 24"
                                             stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 4.5v11.25m0 0L8.25 12m3.75 3.75L15.75 12M4.5 19.5h15" />
                                        </svg>
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-slate-500 text-xs">Belum ada</span>
                                @endif
                            </td>
                            @if (Auth::check() && Auth::user()->name === 'karyawan')
                                <td class="px-4 py-3">
                                    <a href="{{ route('pencatatan.input', $item->id_skpd) }}"
                                       class="inline-flex items-center rounded-lg bg-slate-800 px-2 py-1 text-[11px] text-slate-100 hover:bg-slate-700 transition">
                                        Input
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('pencatatan.update', $item->id_skpd) }}"
                                       class="inline-flex items-center rounded-lg border border-white/15 px-2 py-1 text-[11px] text-slate-100 hover:bg-white/5 transition">
                                        Update
                                    </a>
                                </td>
                            @endif
                            <td class="px-4 py-3">
                                <a href="{{ route('pencatatan.hubungi', $item->id_skpd) }}"
                                   class="inline-flex items-center rounded-lg border border-sky-500/40 bg-sky-500/10 px-2 py-1 text-[11px] text-sky-200 hover:bg-sky-500/20 transition">
                                    Hubungi
                                </a>
                            </td>
                            @if (Auth::check() && Auth::user()->name === 'pengelola')
                                <td class="px-4 py-3">
                                    <form action="{{ route('pencatatan.delete', $item->id_skpd) }}" method="post"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        <button
                                            class="inline-flex items-center rounded-lg bg-rose-600/80 px-2 py-1 text-[11px] text-rose-50 hover:bg-rose-500 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                    @if ($skpd->isEmpty())
                        <tr>
                            <td colspan="11" class="px-4 py-6 text-center text-xs text-slate-500">
                                Belum ada data SKPD.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection