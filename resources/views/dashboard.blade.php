@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan & Statistik')

@section('content')
<div class="space-y-8">

    <!-- Hero Banner Modern Hijau Segar & Aksen Orange -->
    <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 text-white relative overflow-hidden shadow-xl shadow-emerald-900/10">
        <!-- Decorative Blur Orbs -->
        <div class="pointer-events-none absolute -top-20 -right-16 w-72 h-72 rounded-full bg-orange-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 w-64 h-64 rounded-full bg-emerald-300/20 blur-3xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-orange-500 text-white shadow-sm shadow-orange-950/20 mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    Random Forest Algorithm
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                    Klasifikasi Risiko Status Pernikahan Dini
                </h2>
                <p class="text-sm text-emerald-50/90 mt-2.5 leading-relaxed">
                    Aplikasi machine learning ensemble Random Forest dengan teknik <span class="font-bold text-white">Bootstrap Aggregating (Bagging)</span> serta pemilihan fitur acak <span class="font-bold text-orange-200">m = &radic;p</span> guna mengklasifikasi status perceraian pada pernikahan usia muda.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('prediction.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-orange-500 text-white text-xs sm:text-sm font-bold hover:bg-orange-600 transition-all shadow-lg shadow-orange-950/20 hover:-translate-y-0.5">
                        <!-- Heroicon: play -->
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" />
                        </svg>
                        Uji Klasifikasi Sekarang
                    </a>
                    <a href="{{ route('dataset.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs sm:text-sm font-semibold hover:bg-white/25 transition-all">
                        <!-- Heroicon: arrow-up-tray -->
                        <svg class="w-4 h-4 text-orange-200" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                        Kelola / Import Dataset
                    </a>
                </div>
            </div>

            <!-- Mini Visual Pill Card on Hero -->
            <div class="hidden lg:flex flex-col gap-2.5 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 min-w-[230px]">
                <span class="text-[11px] font-bold uppercase tracking-wider text-orange-200">Ringkasan Pipeline</span>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-emerald-100">Jumlah Fitur (p)</span>
                    <span class="font-bold text-white">4 Atribut</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-emerald-100">Partisi Dataset</span>
                    <span class="font-bold text-white">80% : 20%</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-emerald-100">Kriteria Split</span>
                    <span class="font-bold text-orange-200">Gini Impurity</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Total Data -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-md hover:border-emerald-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Dataset</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ number_format($stats['total_data']) }}</p>
            <div class="mt-2.5 text-xs text-slate-500 flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">{{ $stats['training_data'] }} Latih</span>
                <span class="px-2 py-0.5 rounded-md bg-orange-50 text-orange-700 font-semibold">{{ $stats['testing_data'] }} Uji</span>
            </div>
        </div>

        <!-- Model Aktif -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-md hover:border-orange-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Model Aktif</span>
                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center border border-orange-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-lg font-extrabold text-slate-900 mt-4 truncate">
                {{ $stats['active_model']->nama_model ?? 'Belum Ada' }}
            </p>
            <p class="text-xs text-slate-500 mt-1.5">
                @if($stats['active_model'])
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        {{ $stats['active_model']->jumlah_pohon }} Pohon Keputusan
                    </span>
                @else
                    Silakan latih model terlebih dahulu
                @endif
            </p>
        </div>

        <!-- Akurasi Model -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-md hover:border-emerald-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Akurasi Pengujian</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-emerald-600 mt-4">
                @if($stats['active_model'])
                    {{ $stats['active_model']->akurasi_testing !== null ? $stats['active_model']->akurasi_testing . '%' : ($stats['active_model']->akurasi_training !== null ? $stats['active_model']->akurasi_training . '%' : 'N/A') }}
                @else
                    N/A
                @endif
            </p>
            <p class="text-xs text-slate-500 mt-2">
                Training: <span class="font-semibold text-slate-700">{{ $stats['active_model']->akurasi_training ?? 0 }}%</span>
            </p>
        </div>

        <!-- Total Klasifikasi -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-md hover:border-orange-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Klasifikasi</span>
                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center border border-orange-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-900 mt-4">{{ number_format($stats['total_predictions']) }}</p>
            <p class="text-xs text-slate-500 mt-2">Kasus yang telah diuji</p>
        </div>
    </div>

    <!-- Parameter & Variabel Model Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Card Variabel Penelitian -->
        <div class="lg:col-span-2 p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/70 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Struktur Variabel & Parameter Fitur</h3>
                    <p class="text-xs text-slate-400">Variabel prediktor (p = 4) dan 1 label status pernikahan</p>
                </div>
                <span class="hidden sm:inline-flex px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    4 Fitur + 1 Target
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/60 hover:border-emerald-200 transition">
                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100/70 text-emerald-700 uppercase">Fitur 1 (Numerik)</span>
                    <p class="font-bold text-slate-900 text-sm mt-2">Usia Saat Menikah</p>
                    <p class="text-xs text-slate-500 mt-1">Satuan: Tahun (contoh: 15 - 25 tahun)</p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/60 hover:border-orange-200 transition">
                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-orange-100/80 text-orange-700 uppercase">Fitur 2 (Kategorikal)</span>
                    <p class="font-bold text-slate-900 text-sm mt-2">Tingkat Pendidikan</p>
                    <p class="text-xs text-slate-500 mt-1">Nilai: SD, SMP, SMA, D3, S1, S2/S3</p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/60 hover:border-orange-200 transition">
                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-orange-100/80 text-orange-700 uppercase">Fitur 3 (Biner)</span>
                    <p class="font-bold text-slate-900 text-sm mt-2">Status Pekerjaan</p>
                    <p class="text-xs text-slate-500 mt-1">Nilai: Bekerja, Tidak Bekerja</p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/60 hover:border-emerald-200 transition">
                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100/70 text-emerald-700 uppercase">Fitur 4 (Ordinal)</span>
                    <p class="font-bold text-slate-900 text-sm mt-2">Tingkat Pendapatan</p>
                    <p class="text-xs text-slate-500 mt-1">Nilai: Rendah, Sedang, Tinggi</p>
                </div>
            </div>

            <!-- Target Label -->
            <div class="mt-5 p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-emerald-700 to-emerald-800 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-md shadow-emerald-900/10">
                <div>
                    <span class="text-[10px] font-bold text-orange-300 uppercase tracking-wider">Target Klasifikasi (Output)</span>
                    <p class="font-bold text-sm sm:text-base mt-0.5">Status Pernikahan</p>
                </div>
                <div class="flex gap-2 text-xs">
                    <span class="px-3.5 py-1.5 rounded-xl bg-rose-500/20 text-rose-100 font-semibold border border-rose-300/30">Cerai</span>
                    <span class="px-3.5 py-1.5 rounded-xl bg-white/15 text-emerald-50 font-semibold border border-white/25">Tidak Cerai</span>
                </div>
            </div>
        </div>

        <!-- Card Formula / Feature Selection -->
        <div class="p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/70 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                    <h3 class="text-base font-bold text-slate-900">Feature Selection (m = &radic;p)</h3>
                </div>
                <p class="text-xs text-slate-400 mb-5">Formula pemilihan subset fitur acak pada setiap node</p>
                
                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100 space-y-3">
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-600">Total Fitur (p):</span>
                        <span class="font-bold text-slate-900">4 Fitur</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-600">Rumus Sub-fitur:</span>
                        <span class="font-bold text-emerald-700">m = &radic;p</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-600">Hasil Hitung:</span>
                        <span class="px-2 py-0.5 rounded-md bg-orange-100 text-orange-700 font-bold">m = &radic;4 = 2 Fitur</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-600">Metode Evaluasi Node:</span>
                        <span class="font-bold text-slate-900">Gini Impurity</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('model.index') }}" class="w-full py-2.5 px-4 rounded-2xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition flex items-center justify-center gap-2 shadow-sm shadow-emerald-600/20">
                    Pelajari & Konfigurasi Pohon
                    <!-- Heroicon: arrow-right -->
                    <svg class="w-3.5 h-3.5 text-orange-200" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Riwayat Klasifikasi Terbaru -->
    <div class="p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/70 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-900">Klasifikasi Kasus Terakhir</h3>
                <p class="text-xs text-slate-400">Daftar uji status pernikahan yang baru dijalankan</p>
            </div>
            <a href="{{ route('prediction.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-orange-600 hover:text-orange-700 transition">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-emerald-50/50 border-b border-emerald-100/80 text-emerald-900 uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4 font-bold rounded-tl-xl">Usia</th>
                        <th class="py-3.5 px-3 font-bold">Pendidikan</th>
                        <th class="py-3.5 px-3 font-bold">Pekerjaan</th>
                        <th class="py-3.5 px-3 font-bold">Pendapatan</th>
                        <th class="py-3.5 px-3 font-bold">Hasil Klasifikasi</th>
                        <th class="py-3.5 px-3 font-bold">Keyakinan</th>
                        <th class="py-3.5 px-4 font-bold rounded-tr-xl">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($latestPredictions as $p)
                        <tr class="hover:bg-emerald-50/30 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $p->usia_menikah }} th</td>
                            <td class="py-3.5 px-3 text-slate-700">{{ $p->pendidikan }}</td>
                            <td class="py-3.5 px-3 text-slate-600">{{ $p->pekerjaan }}</td>
                            <td class="py-3.5 px-3 text-slate-600">{{ $p->pendapatan }}</td>
                            <td class="py-3.5 px-3">
                                @if($p->hasil_prediksi == 'Cerai')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold text-[11px] bg-rose-50 text-rose-700 border border-rose-200/70">
                                        Cerai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        Tidak Cerai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 font-bold text-orange-600">{{ $p->confidence }}%</td>
                            <td class="py-3.5 px-4 text-slate-400">{{ $p->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada riwayat klasifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
