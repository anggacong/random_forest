@extends('layouts.app')

@section('title', 'Uji Klasifikasi')
@section('page_title', 'Uji Klasifikasi Kasus Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('prediction.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 hover:text-emerald-700 hover:border-emerald-200 transition shadow-sm">
            &larr; Riwayat Klasifikasi
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/70 shadow-sm">
        
        <!-- Header Info -->
        <div class="mb-6 pb-5 border-b border-slate-100 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-orange-50 text-orange-500 border border-orange-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                </svg>
            </div>
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Input Data Kasus untuk Klasifikasi</h2>
                <p class="text-xs text-slate-400 mt-0.5">Klasifikasikan potensi status pernikahan menggunakan model Random Forest</p>
            </div>
        </div>

        @if(!$activeModel)
            <div class="p-6 rounded-2xl bg-orange-50 border border-orange-200 text-xs text-orange-950 mb-6">
                <div class="flex items-center gap-2 font-bold mb-1.5 text-orange-800">
                    <svg class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    Belum Ada Model Random Forest yang Aktif
                </div>
                <p class="text-orange-900/80 leading-relaxed">
                    Silakan lakukan pelatihan model terlebih dahulu di menu <strong>Model & Training</strong> sebelum menjalankan klasifikasi.
                </p>
                <div class="mt-4">
                    <a href="{{ route('model.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700 transition shadow-sm">
                        Ke Halaman Training &rarr;
                    </a>
                </div>
            </div>
        @else
            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 mb-6 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div>
                    <span class="text-emerald-700 block text-[11px] font-semibold">Model Aktif yang Digunakan:</span>
                    <span class="font-extrabold text-emerald-950 text-sm">{{ $activeModel->nama_model }}</span>
                </div>
                <span class="px-3 py-1 rounded-full bg-orange-500 text-white font-bold text-[11px] shadow-sm shadow-orange-500/20">
                    {{ $activeModel->jumlah_pohon }} Pohon Keputusan
                </span>
            </div>

            <form action="{{ route('prediction.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Usia Saat Menikah -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Usia Saat Menikah (Tahun)</label>
                    <input type="number" name="usia_menikah" min="10" max="60" required placeholder="Contoh: 16"
                           class="w-full px-4 py-3 rounded-2xl text-xs border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition bg-slate-50/50 focus:bg-white"
                           value="{{ old('usia_menikah') }}">
                    <span class="text-[11px] text-slate-400 mt-1.5 block">Biasanya pernikahan usia anak berkisar di bawah 19 tahun.</span>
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
                        <option value="">-- Pilih Tingkat Pendapatan --</option>
                        <option value="Rendah" {{ old('pendapatan') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="Sedang" {{ old('pendapatan') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Tinggi" {{ old('pendapatan') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>

                <div class="pt-5 flex items-center justify-end gap-3 border-t border-slate-100">
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition shadow-md shadow-emerald-600/20 flex items-center justify-center gap-2">
                        <!-- Heroicon: sparkles -->
                        <svg class="w-4 h-4 text-orange-200" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                        </svg>
                        Jalankan Klasifikasi
                    </button>
                </div>
            </form>
        @endif

    </div>
</div>
@endsection
