@extends('layouts.app')

@section('title', 'Update Dokumen')
@section('page_title', 'Update Dokumen')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="rounded-xl border border-white/10 bg-slate-900/70 backdrop-blur-md shadow-2xl">
        <div class="border-b border-white/5 px-6 py-4">
            <h2 class="text-xl font-semibold text-slate-100">Update Dokumen</h2>
            <p class="text-[13px] text-slate-400 mt-1">SKPD: {{ $data->nama_skpd ?? '—' }}</p>
        </div>
        <form action="{{ route('pencatatan.update3', ['id_skpd' => $data->id_skpd]) }}" method="post" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="id_skpd" value="{{ $data->id_skpd }}">

            {{-- Tahun & Tanggal --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Tahun Pengumpulan</label>
                    <input type="number" name="tahun_pengumpulan" value="{{ old('tahun_pengumpulan', $data->tahun_pengumpulan ?? '') }}" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Tanggal Pengumpulan</label>
                    <input type="date" name="tanggal_pengumpulan" value="{{ old('tanggal_pengumpulan', $data->tanggal_pengumpulan ?? '') }}" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
            </div>

            {{-- Status Pengumpulan --}}
            <div>
                <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Status Pengumpulan</label>
                <select name="status_pengumpulan" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                    <option value="" disabled>Pilih salah satu</option>
                    <option value="sedang_dikerjakan" {{ (old('status_pengumpulan', $data->status_pengumpulan ?? '') == 'sedang_dikerjakan') ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="sudah" {{ (old('status_pengumpulan', $data->status_pengumpulan ?? '') == 'sudah') ? 'selected' : '' }}>Sudah</option>
                </select>
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Keterangan</label>
                <input type="text" name="keterangan_pengumpulan" value="{{ old('keterangan_pengumpulan', $data->keterangan_pengumpulan ?? '') }}" required class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
            </div>

            {{-- File Upload --}}
            <div>
                <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Input File</label>
                <input type="file" name="file" id="file" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-500/20 file:text-indigo-300 hover:file:bg-indigo-500/30 transition">
                @if($data->file ?? false)
                    <p class="mt-1 text-[11px] text-slate-400">
                        File saat ini:
                        <a href="{{ asset('file/' . $data->file) }}" class="text-sky-300 hover:text-sky-200">
                            Lihat dokumen
                        </a>
                    </p>
                @endif
            </div>

            {{-- Publikasi & Links --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Judul Publikasi</label>
                    <input type="text" name="judul_publikasi" value="{{ old('judul_publikasi', $data->judul_publikasi ?? '') }}" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Link Publikasi</label>
                    <input type="url" name="link_publikasi" value="{{ old('link_publikasi', $data->link_publikasi ?? '') }}" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Link Metadata</label>
                    <input type="url" name="link_metadata" value="{{ old('link_metadata', $data->link_metadata ?? '') }}" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Link Rekomendasi</label>
                    <input type="url" name="link_rekomendasi" value="{{ old('link_rekomendasi', $data->link_rekomendasi ?? '') }}" class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition">
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end pt-2">
                <button type="submit" class="rounded-lg bg-indigo-500 px-5 py-2 text-[13px] font-medium text-white hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition">
                    Update Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection