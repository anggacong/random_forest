@extends('layouts.app')

@section('title', 'Detail Model ' . $model->nama_model)
@section('page_title', 'Evaluasi Model: ' . $model->nama_model)

@section('content')
<div class="space-y-8">

    <!-- Top Action / Breadcrumbs -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('model.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 hover:text-emerald-700 hover:border-emerald-200 transition shadow-sm">
            &larr; Kembali ke Daftar Model
        </a>
        @if(!$model->is_active)
            <form action="{{ route('model.activate', $model) }}" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition shadow-md shadow-emerald-600/20">
                    Aktifkan Model Ini
                </button>
            </form>
        @else
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Model Sedang Aktif
            </span>
        @endif
    </div>

    <!-- Metrik Evaluasi Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Akurasi Pengujian -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:border-emerald-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Akurasi Pengujian</span>
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Testing</span>
            </div>
            <p class="text-3xl font-extrabold text-emerald-600 mt-3">
                {{ isset($confusionMatrix['accuracy']) ? $confusionMatrix['accuracy'] . '%' : ($model->akurasi_testing !== null ? $model->akurasi_testing . '%' : 'N/A') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1.5">Berdasarkan data testing tersimpan</p>
        </div>

        <!-- Precision -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:border-orange-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Precision</span>
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-orange-50 text-orange-700">Cerai (+)</span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900 mt-3">
                {{ $confusionMatrix ? $confusionMatrix['precision'] . '%' : 'N/A' }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1.5">Ketepatan klasifikasi kelas Cerai</p>
        </div>

        <!-- Recall -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:border-emerald-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Recall / Sensitivitas</span>
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Cerai (+)</span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900 mt-3">
                {{ $confusionMatrix ? $confusionMatrix['recall'] . '%' : 'N/A' }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1.5">Cakupan kasus Cerai terdeteksi</p>
        </div>

        <!-- F1 Score -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:border-orange-200 hover:-translate-y-0.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">F1-Score</span>
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-orange-50 text-orange-700">Harmonic</span>
            </div>
            <p class="text-3xl font-extrabold text-orange-500 mt-3">
                {{ $confusionMatrix ? $confusionMatrix['f1_score'] . '%' : 'N/A' }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1.5">Harmoni Precision dan Recall</p>
        </div>
    </div>

    <!-- Confusion Matrix & Ringkasan Parameter Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Confusion Matrix Table -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm">
            <h3 class="text-base font-bold text-slate-900 mb-1">Confusion Matrix (Data Pengujian)</h3>
            <p class="text-xs text-slate-400 mb-6">Tabel perbandingan nilai aktual dan hasil klasifikasi ensemble Random Forest</p>

            @if($confusionMatrix)
                <div class="overflow-x-auto">
                    <table class="w-full text-center text-xs">
                        <thead>
                            <tr>
                                <th class="p-3 bg-transparent"></th>
                                <th colspan="2" class="p-2.5 bg-emerald-50/70 rounded-t-2xl font-bold text-emerald-900 uppercase tracking-wider">Klasifikasi Model</th>
                            </tr>
                            <tr class="text-slate-500 border-b border-slate-100">
                                <th class="p-3 text-left font-bold text-slate-900 uppercase">Aktual Data</th>
                                <th class="p-3 font-bold text-rose-700 bg-rose-50/50">Cerai</th>
                                <th class="p-3 font-bold text-emerald-700 bg-emerald-50/50">Tidak Cerai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="p-3 text-left font-bold text-rose-700 bg-rose-50/30">Cerai</td>
                                <td class="p-4 bg-rose-50/70 font-extrabold text-lg text-rose-900">
                                    {{ $confusionMatrix['matrix']['TP'] }}
                                    <span class="block text-[10px] text-rose-600 font-semibold">True Positive (TP)</span>
                                </td>
                                <td class="p-4 bg-slate-50 font-bold text-base text-slate-700">
                                    {{ $confusionMatrix['matrix']['FN'] }}
                                    <span class="block text-[10px] text-slate-400 font-normal">False Negative (FN)</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-3 text-left font-bold text-emerald-700 bg-emerald-50/30">Tidak Cerai</td>
                                <td class="p-4 bg-slate-50 font-bold text-base text-slate-700">
                                    {{ $confusionMatrix['matrix']['FP'] }}
                                    <span class="block text-[10px] text-slate-400 font-normal">False Positive (FP)</span>
                                </td>
                                <td class="p-4 bg-emerald-50/70 font-extrabold text-lg text-emerald-900">
                                    {{ $confusionMatrix['matrix']['TN'] }}
                                    <span class="block text-[10px] text-emerald-600 font-semibold">True Negative (TN)</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 p-4 rounded-2xl bg-slate-50/80 border border-slate-200/60 text-xs text-slate-600 flex justify-between">
                    <span>Total Sampel Uji: <strong class="text-slate-900">{{ $confusionMatrix['total'] }}</strong></span>
                    <span>Klasifikasi Benar: <strong class="text-emerald-700">{{ $confusionMatrix['correct'] }}</strong></span>
                </div>
            @else
                <div class="p-8 text-center text-slate-400 text-xs">
                    Belum ada data pengujian (testing) di database untuk membuat Confusion Matrix.
                </div>
            @endif
        </div>

        <!-- Detail Konfigurasi Pohon -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Parameter Hutan Keputusan</h3>
                <p class="text-xs text-slate-400 mb-6">Rincian parameter pembuatan pohon dan sampel</p>

                <div class="space-y-3.5 text-xs">
                    <div class="flex items-center justify-between py-2.5 border-b border-slate-100">
                        <span class="text-slate-500">Jumlah Pohon Keputusan (n_trees):</span>
                        <span class="px-2.5 py-0.5 rounded-lg bg-orange-50 text-orange-700 font-bold border border-orange-200/60">{{ $model->jumlah_pohon }} Pohon</span>
                    </div>

                    <div class="flex items-center justify-between py-2.5 border-b border-slate-100">
                        <span class="text-slate-500">Subset Fitur Terpilih (m):</span>
                        <span class="font-bold text-emerald-700">m = &radic;p = &radic;4 = {{ $model->jumlah_fitur }} Fitur</span>
                    </div>

                    <div class="flex items-center justify-between py-2.5 border-b border-slate-100">
                        <span class="text-slate-500">Sampel Data Pelatihan (N):</span>
                        <span class="font-bold text-slate-900">{{ $model->jumlah_data_training }} Baris Data</span>
                    </div>

                    <div class="flex items-center justify-between py-2.5 border-b border-slate-100">
                        <span class="text-slate-500">Metode Penarikan Sampel:</span>
                        <span class="font-bold text-slate-900">Balanced Bootstrap Sampling</span>
                    </div>

                    <div class="flex items-center justify-between py-2.5 border-b border-slate-100">
                        <span class="text-slate-500">Akurasi Data Pelatihan:</span>
                        <span class="font-bold text-emerald-600">{{ $model->akurasi_training ?? 0 }}%</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('prediction.create') }}" class="w-full py-3 px-4 rounded-2xl bg-orange-500 text-white text-xs font-bold hover:bg-orange-600 transition flex items-center justify-center gap-2 shadow-md shadow-orange-500/20">
                    Lakukan Uji Coba Klasifikasi dengan Model Ini
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>

    </div>

    <!-- Rincian Hasil Pengujian Per Baris -->
    @if($confusionMatrix && count($confusionMatrix['details']) > 0)
        <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Rincian Pengujian Kasus Nyata</h3>
                    <p class="text-xs text-slate-400">Verifikasi satu per satu hasil voting pohon terhadap data aktual</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    {{ count($confusionMatrix['details']) }} Kasus
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-emerald-50/60 border-b border-emerald-100/80 text-emerald-900 uppercase tracking-wider text-[11px]">
                            <th class="py-3.5 px-6 font-bold">No</th>
                            <th class="py-3.5 px-4 font-bold">Usia</th>
                            <th class="py-3.5 px-4 font-bold">Pendidikan</th>
                            <th class="py-3.5 px-4 font-bold">Pekerjaan</th>
                            <th class="py-3.5 px-4 font-bold">Pendapatan</th>
                            <th class="py-3.5 px-4 font-bold">Aktual</th>
                            <th class="py-3.5 px-4 font-bold">Klasifikasi RF</th>
                            <th class="py-3.5 px-4 font-bold">Keyakinan</th>
                            <th class="py-3.5 px-6 font-bold text-right">Kesesuaian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($confusionMatrix['details'] as $idx => $row)
                            <tr class="hover:bg-emerald-50/30 transition">
                                <td class="py-3.5 px-6 text-slate-400 font-medium">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $row['usia_menikah'] ?? '-' }} th</td>
                                <td class="py-3.5 px-4 text-slate-700">{{ $row['pendidikan'] ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600">{{ $row['pekerjaan'] ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600">{{ $row['pendapatan'] ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $row['actual'] }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $row['predicted'] }}</td>
                                <td class="py-3.5 px-4 font-bold text-orange-600">{{ $row['confidence'] }}%</td>
                                <td class="py-3.5 px-6 text-right">
                                    @if($row['correct'])
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                            Sesuai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Meleset
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
