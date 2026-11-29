@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan & Statistik')

@section('content')
<div class="space-y-8">

    <!-- Hero Card / Info Banner Modern Putih -->
    <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-b from-gray-50 to-white border border-gray-100 relative overflow-hidden shadow-sm">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-900 text-white mb-4">
                Random Forest Algorithm
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Klasifikasi Risiko Status Pernikahan Dini</h2>
            <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                Aplikasi machine learning ensemble Random Forest dengan teknik <span class="font-semibold text-gray-800">Bootstrap Aggregating (Bagging)</span> serta pemilihan fitur acak <span class="font-semibold text-gray-800">m = &radic;p</span> guna mengklasifikasi status perceraian pada pernikahan usia muda.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('prediction.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-900 text-white text-xs sm:text-sm font-semibold hover:bg-black transition shadow-sm">
                    <!-- Heroicon: play -->
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" />
                    </svg>
                    Uji Klasifikasi Sekarang
                </a>
                <a href="{{ route('dataset.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-gray-700 text-xs sm:text-sm font-semibold hover:bg-gray-50 transition">
                    <!-- Heroicon: arrow-up-tray -->
                    <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    Kelola / Import Dataset
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Total Data -->
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Dataset</span>
                <div class="w-9 h-9 rounded-xl bg-gray-50 text-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mt-4">{{ number_format($stats['total_data']) }}</p>
            <div class="mt-2 text-xs text-gray-500 flex items-center gap-2">
                <span class="text-gray-700 font-medium">{{ $stats['training_data'] }} Pelatihan</span>
                <span>•</span>
                <span class="text-gray-700 font-medium">{{ $stats['testing_data'] }} Pengujian</span>
            </div>
        </div>

        <!-- Model Aktif -->
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Model Aktif</span>
                <div class="w-9 h-9 rounded-xl bg-gray-50 text-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-lg font-bold text-gray-900 mt-4 truncate">
                {{ $stats['active_model']->nama_model ?? 'Belum Ada' }}
            </p>
            <p class="text-xs text-gray-500 mt-1">
                @if($stats['active_model'])
                    {{ $stats['active_model']->jumlah_pohon }} Pohon Keputusan
                @else
                    Silakan latih model terlebih dahulu
                @endif
            </p>
        </div>

        <!-- Akurasi Model -->
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Akurasi Pengujian</span>
                <div class="w-9 h-9 rounded-xl bg-gray-50 text-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mt-4">
                @if($stats['active_model'])
                    {{ $stats['active_model']->akurasi_testing !== null ? $stats['active_model']->akurasi_testing . '%' : ($stats['active_model']->akurasi_training !== null ? $stats['active_model']->akurasi_training . '%' : 'N/A') }}
                @else
                    N/A
                @endif
            </p>
            <p class="text-xs text-gray-500 mt-2">
                Training: {{ $stats['active_model']->akurasi_training ?? 0 }}%
            </p>
        </div>

        <!-- Total Klasifikasi -->
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Klasifikasi</span>
                <div class="w-9 h-9 rounded-xl bg-gray-50 text-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mt-4">{{ number_format($stats['total_predictions']) }}</p>
            <p class="text-xs text-gray-500 mt-2">Kasus yang telah diuji</p>
        </div>
    </div>

    <!-- Parameter & Variabel Model Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Card Variabel Penelitian -->
        <div class="lg:col-span-2 p-6 rounded-2xl bg-white border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-1">Struktur Variabel & Parameter Fitur</h3>
            <p class="text-xs text-gray-400 mb-6">Variabel prediktor (p = 4) dan 1 label status pernikahan</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <span class="text-xs font-semibold text-gray-400 uppercase">Fitur 1 (Numerik)</span>
                    <p class="font-bold text-gray-900 text-sm mt-1">Usia Saat Menikah</p>
                    <p class="text-xs text-gray-500 mt-1">Satuan: Tahun (contoh: 15 - 25 tahun)</p>
                </div>

                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <span class="text-xs font-semibold text-gray-400 uppercase">Fitur 2 (Kategorikal)</span>
                    <p class="font-bold text-gray-900 text-sm mt-1">Tingkat Pendidikan</p>
                    <p class="text-xs text-gray-500 mt-1">Nilai: SD, SMP, SMA, D3, S1, S2/S3</p>
                </div>

                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <span class="text-xs font-semibold text-gray-400 uppercase">Fitur 3 (Biner)</span>
                    <p class="font-bold text-gray-900 text-sm mt-1">Status Pekerjaan</p>
                    <p class="text-xs text-gray-500 mt-1">Nilai: Bekerja, Tidak Bekerja</p>
                </div>

                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                    <span class="text-xs font-semibold text-gray-400 uppercase">Fitur 4 (Ordinal)</span>
                    <p class="font-bold text-gray-900 text-sm mt-1">Tingkat Pendapatan</p>
                    <p class="text-xs text-gray-500 mt-1">Nilai: Rendah, Sedang, Tinggi</p>
                </div>
            </div>

            <!-- Target Label -->
            <div class="mt-4 p-4 rounded-xl bg-gray-900 text-white flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Target Klasifikasi (Output)</span>
                    <p class="font-bold text-sm sm:text-base mt-0.5">Status Pernikahan</p>
                </div>
                <div class="flex gap-2 text-xs">
                    <span class="px-3 py-1 rounded-lg bg-gray-800 text-rose-300 font-medium border border-gray-700">Cerai</span>
                    <span class="px-3 py-1 rounded-lg bg-gray-800 text-emerald-300 font-medium border border-gray-700">Tidak Cerai</span>
                </div>
            </div>
        </div>

        <!-- Card Formula / Feature Selection -->
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Feature Selection (m = &radic;p)</h3>
                <p class="text-xs text-gray-400 mb-4">Formula pemilihan subset fitur acak pada setiap node</p>
                
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-3">
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500">Total Fitur (p):</span>
                        <span class="font-bold text-gray-900">4 Fitur</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500">Rumus Sub-fitur:</span>
                        <span class="font-bold text-gray-900">m = &radic;p</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500">Hasil Hitung:</span>
                        <span class="font-bold text-gray-900">m = &radic;4 = 2 Fitur</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500">Metode Evaluasi Node:</span>
                        <span class="font-bold text-gray-900">Gini Impurity</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <a href="{{ route('model.index') }}" class="w-full py-2.5 px-4 rounded-xl bg-gray-100 text-gray-800 text-xs font-semibold hover:bg-gray-200 transition flex items-center justify-center gap-2">
                    Pelajari & Konfigurasi Pohon
                    <!-- Heroicon: arrow-right -->
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Riwayat Klasifikasi Terbaru -->
    <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-gray-900">Klasifikasi Kasus Terakhir</h3>
                <p class="text-xs text-gray-400">Daftar uji status pernikahan yang baru dijalankan</p>
            </div>
            <a href="{{ route('prediction.index') }}" class="text-xs font-semibold text-gray-700 hover:text-black transition">Lihat Semua &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-gray-100 text-gray-400 uppercase tracking-wider">
                        <th class="py-3 px-3">Usia</th>
                        <th class="py-3 px-3">Pendidikan</th>
                        <th class="py-3 px-3">Pekerjaan</th>
                        <th class="py-3 px-3">Pendapatan</th>
                        <th class="py-3 px-3">Hasil Klasifikasi</th>
                        <th class="py-3 px-3">Keyakinan</th>
                        <th class="py-3 px-3">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($latestPredictions as $p)
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 px-3 font-semibold text-gray-900">{{ $p->usia_menikah }} th</td>
                            <td class="py-3 px-3">{{ $p->pendidikan }}</td>
                            <td class="py-3 px-3">{{ $p->pekerjaan }}</td>
                            <td class="py-3 px-3">{{ $p->pendapatan }}</td>
                            <td class="py-3 px-3">
                                @if($p->hasil_prediksi == 'Cerai')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md font-semibold text-[11px] bg-rose-50 text-rose-700 border border-rose-100">
                                        Cerai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md font-semibold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        Tidak Cerai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 font-medium text-gray-700">{{ $p->confidence }}%</td>
                            <td class="py-3 px-3 text-gray-400">{{ $p->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-gray-400">Belum ada riwayat klasifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
