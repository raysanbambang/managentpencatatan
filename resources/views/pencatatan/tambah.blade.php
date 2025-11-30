@extends('layouts.app')

@section('title', 'Tambah Dinas')
@section('page_title', 'Tambah Dinas')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Form</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-50">
            Tambah Data Dinas & Pengelola
        </h1>
        <p class="mt-1 text-sm text-slate-400">
            Lengkapi informasi identitas dinas dan pengelola untuk keperluan pencatatan.
        </p>
    </div>

    <div class="rounded-2xl border border-white/10 bg-slate-900/80 shadow-[0_24px_80px_rgba(15,23,42,0.90)] backdrop-blur-xl">
        <form action="{{ route('pencatatan.submit') }}" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-[0.18em] text-slate-400 mb-2">
                        Nama Dinas
                    </label>
                    <input type="text" name="nama_skpd"
                           class="w-full rounded-xl border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"
                           placeholder="Contoh: Dinas Kominfo" required>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase tracking-[0.18em] text-slate-400 mb-2">
                        Alamat Dinas
                    </label>
                    <input type="text" name="alamat_skpd"
                           class="w-full rounded-xl border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"
                           placeholder="Alamat lengkap dinas" required>
                </div>
            </div>

            <div class="border-t border-white/5 pt-4 mt-2">
                <p class="text-xs uppercase tracking-[0.18em] text-slate-500 mb-3">
                    Data Pengelola
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-[0.18em] text-slate-400 mb-2">
                            NIP Pengelola
                        </label>
                        <input type="number" name="nip"
                               class="w-full rounded-xl border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"
                               placeholder="Masukkan NIP" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-[0.18em] text-slate-400 mb-2">
                            Nama Pengelola
                        </label>
                        <input type="text" name="nama_pengelola"
                               class="w-full rounded-xl border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"
                               placeholder="Nama lengkap" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium uppercase tracking-[0.18em] text-slate-400 mb-2">
                            Kontak Pengelola (HP/WhatsApp)
                        </label>
                        <input type="number" name="kontak_pengelola"
                               class="w-full rounded-xl border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500"
                               placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5 mt-2">
                <a href="{{ route('tables') }}"
                   class="text-xs text-slate-400 hover:text-slate-200 transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-500 px-3 py-1.5 text-xs font-medium text-white shadow-lg shadow-indigo-500/40 hover:bg-indigo-400 hover:shadow-indigo-400/50 transition-all duration-150">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection