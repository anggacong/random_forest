@extends('layouts.app')

@section('title', 'Uji Prediksi')
@section('page_title', 'Uji Prediksi Kasus Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm">
        
        <!-- Header Info -->
        <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-gray-900">Input Data Kasus untuk Prediksi</h2>
                <p class="text-xs text-gray-400 mt-0.5">Klasifikasikan potensi status pernikahan menggunakan model Random Forest</p>
            </div>
            <a href="{{ route('prediction.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-900">&larr; Riwayat Prediksi</a>
        </div>

        @if(!$activeModel)
            <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 mb-6">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <svg class="w-4 h-4 text-amber-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    Belum Ada Model Random Forest yang Aktif
                </div>
                <p class="text-amber-800">
                    Silakan lakukan pelatihan model terlebih dahulu di menu <strong>Model & Training</strong> sebelum menjalankan klasifikasi prediksi.
                </p>
                <div class="mt-4">
                    <a href="{{ route('model.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-900 text-white font-semibold">
                        Ke Halaman Training &rarr;
                    </a>
                </div>
            </div>
        @else
            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 mb-6 flex items-center justify-between text-xs">
                <div>
                    <span class="text-gray-400 block text-[11px]">Model Aktif yang Digunakan:</span>
                    <span class="font-bold text-gray-900">{{ $activeModel->nama_model }}</span>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-gray-200 text-gray-800 font-semibold text-[11px]">
                    {{ $activeModel->jumlah_pohon }} Pohon Keputusan
                </span>
            </div>

            <form action="{{ route('prediction.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Usia Saat Menikah -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Usia Saat Menikah (Tahun)</label>
                    <input type="number" name="usia_menikah" min="10" max="60" required placeholder="Contoh: 16"
                           class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white"
                           value="{{ old('usia_menikah') }}">
                    <span class="text-[11px] text-gray-400 mt-1 block">Biasanya pernikahan usia anak berkisar di bawah 19 tahun.</span>
                </div>

                <!-- Pendidikan -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pendidikan Terakhir</label>
                    <select name="pendidikan" required class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                        <option value="">-- Pilih Pendidikan --</option>
                        @foreach(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2/S3'] as $pend)
                            <option value="{{ $pend }}" {{ old('pendidikan') == $pend ? 'selected' : '' }}>{{ $pend }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Pekerjaan -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Status Pekerjaan</label>
                    <select name="pekerjaan" required class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                        <option value="">-- Pilih Status Pekerjaan --</option>
                        <option value="Bekerja" {{ old('pekerjaan') == 'Bekerja' ? 'selected' : '' }}>Bekerja</option>
                        <option value="Tidak Bekerja" {{ old('pekerjaan') == 'Tidak Bekerja' ? 'selected' : '' }}>Tidak Bekerja</option>
                    </select>
                </div>

                <!-- Pendapatan -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Tingkat Pendapatan</label>
                    <select name="pendapatan" required class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                        <option value="">-- Pilih Tingkat Pendapatan --</option>
                        <option value="Rendah" {{ old('pendapatan') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="Sedang" {{ old('pendapatan') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Tinggi" {{ old('pendapatan') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition shadow-sm flex items-center justify-center gap-2">
                        <!-- Heroicon: sparkles -->
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                        </svg>
                        Jalankan Klasifikasi Prediksi
                    </button>
                </div>
            </form>
        @endif

    </div>
</div>
@endsection

