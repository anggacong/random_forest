@extends('layouts.app')

@section('title', 'Tambah Data')
@section('page_title', 'Tambah Data Manual ke Dataset')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('dataset.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 hover:text-emerald-700 hover:border-emerald-200 transition shadow-sm">
            &larr; Kembali ke Dataset
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/70 shadow-sm">
        <div class="mb-6 pb-5 border-b border-slate-100 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </div>
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Form Input Data Baru</h2>
                <p class="text-xs text-slate-400 mt-0.5">Masukkan data kasus pernikahan dengan variabel yang valid</p>
            </div>
        </div>

        <form action="{{ route('dataset.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Jenis Data (Training/Testing) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Peruntukan Data</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3.5 rounded-2xl border border-slate-200 cursor-pointer hover:border-emerald-400 hover:bg-emerald-50/30 transition">
                        <input type="radio" name="jenis_data" value="training" checked class="accent-emerald-600 w-4 h-4">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">Data Pelatihan (Training)</span>
                            <span class="block text-[11px] text-slate-400">Untuk melatih pohon keputusan</span>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3.5 rounded-2xl border border-slate-200 cursor-pointer hover:border-orange-400 hover:bg-orange-50/30 transition">
                        <input type="radio" name="jenis_data" value="testing" class="accent-orange-500 w-4 h-4">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">Data Pengujian (Testing)</span>
                            <span class="block text-[11px] text-slate-400">Untuk mengevaluasi akurasi</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Usia Saat Menikah -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Usia Saat Menikah (Tahun)</label>
                <input type="number" name="usia_menikah" min="10" max="60" required placeholder="Contoh: 17"
                       class="w-full px-4 py-3 rounded-2xl text-xs border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition bg-slate-50/50 focus:bg-white"
                       value="{{ old('usia_menikah') }}">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Pendidikan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pendidikan Terakhir</label>
                    <select name="pendidikan" required class="w-full px-4 py-3 rounded-2xl text-xs border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition bg-slate-50/50 focus:bg-white">
                        <option value="">-- Pilih Pendidikan --</option>
                        @foreach(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2/S3'] as $pend)
                            <option value="{{ $pend }}" {{ old('pendidikan') == $pend ? 'selected' : '' }}>{{ $pend }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Pekerjaan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Pekerjaan</label>
                    <select name="pekerjaan" required class="w-full px-4 py-3 rounded-2xl text-xs border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition bg-slate-50/50 focus:bg-white">
                        <option value="">-- Pilih Status Pekerjaan --</option>
                        <option value="Bekerja" {{ old('pekerjaan') == 'Bekerja' ? 'selected' : '' }}>Bekerja</option>
                        <option value="Tidak Bekerja" {{ old('pekerjaan') == 'Tidak Bekerja' ? 'selected' : '' }}>Tidak Bekerja</option>
                    </select>
                </div>
            </div>

            <!-- Pendapatan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tingkat Pendapatan</label>
                <select name="pendapatan" required class="w-full px-4 py-3 rounded-2xl text-xs border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition bg-slate-50/50 focus:bg-white">
                    <option value="">-- Pilih Pendapatan --</option>
                    <option value="Rendah" {{ old('pendapatan') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="Sedang" {{ old('pendapatan') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="Tinggi" {{ old('pendapatan') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>

            <!-- Status Pernikahan (Label) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Status Pernikahan (Label/Keluaran)</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2.5 p-3.5 rounded-2xl border border-slate-200 cursor-pointer hover:border-rose-300 hover:bg-rose-50/30 transition">
                        <input type="radio" name="status_pernikahan" value="Cerai" checked class="accent-rose-600 w-4 h-4">
                        <span class="text-xs font-bold text-rose-700">Cerai</span>
                    </label>
                    <label class="flex items-center gap-2.5 p-3.5 rounded-2xl border border-slate-200 cursor-pointer hover:border-emerald-400 hover:bg-emerald-50/30 transition">
                        <input type="radio" name="status_pernikahan" value="Tidak Cerai" class="accent-emerald-600 w-4 h-4">
                        <span class="text-xs font-bold text-emerald-700">Tidak Cerai</span>
                    </label>
                </div>
            </div>

            <div class="pt-5 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('dataset.index') }}" class="px-5 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-2xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition shadow-md shadow-emerald-600/20">
                    Simpan Data ke Database
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
