@extends('layouts.app')

@section('title', 'Input Dokumen')
@section('page_title', 'Input Dokumen')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Dokumen</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-50">
            Input Dokumen untuk {{ $skpd->nama_skpd }}
        </h1>
        <p class="mt-1 text-sm text-slate-400">
            Lengkapi informasi pengumpulan dokumen dan lampirkan file jika tersedia.
        </p>
    </div>

    <div class="rounded-2xl border border-white/10 bg-slate-900/80 shadow-[0_24px_80px_rgba(15,23,42,0.90)] backdrop-blur-xl">
        <form action="{{ route('pencatatan.klik', ['id_skpd' => $skpd->id_skpd]) }}"
              method="POST" enctype="multipart/form-data"
              class="p-5 sm:p-6 space-y-4">
            @csrf

            <input type="hidden" name="id_skpd" value="{{ $skpd->id_skpd }}">

            {{-- Tahun & Tanggal --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Tahun Pengumpulan</label>
                    <input type="number" name="tahun_pengumpulan" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Tanggal Pengumpulan</label>
                    <input type="date" name="tanggal_pengumpulan" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
            </div>

            {{-- Status Pengumpulan --}}
            <div>
                <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Status Pengumpulan</label>
                <select name="status_pengumpulan" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                    <option value="" disabled selected>Pilih salah satu</option>
                    <option value="sedang_dikerjakan">Sedang Dikerjakan</option>
                    <option value="sudah">Sudah</option>
                </select>
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Keterangan</label>
                <input type="text" name="keterangan_pengumpulan" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
            </div>

            {{-- File Upload --}}
            <div>
                <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Input File</label>
                <input type="file" name="file" id="file" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-500/20 file:text-indigo-300 hover:file:bg-indigo-500/30 transition">
            </div>

            {{-- Publikasi & Links --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Judul Publikasi</label>
                    <input type="text" name="judul_publikasi" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Link Publikasi</label>
                    <input type="url" name="link_publikasi" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Link Metadata</label>
                    <input type="url" name="link_metadata" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Link Rekomendasi</label>
                    <input type="url" name="link_rekomendasi" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5 mt-2">
                <a href="{{ route('tables') }}"
                   class="text-xs text-slate-400 hover:text-slate-200 transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-500 px-3 py-1.5 text-xs font-medium text-white shadow-lg shadow-indigo-500/40 hover:bg-indigo-400 hover:shadow-indigo-400/50 transition-all duration-150">
                    Simpan Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection