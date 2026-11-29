@extends('layouts.app')

@section('title', 'Detail Model ' . $model->nama_model)
@section('page_title', 'Evaluasi Model: ' . $model->nama_model)

@section('content')
<div class="space-y-8">

    <!-- Top Action / Breadcrumbs -->
    <div class="flex items-center justify-between">
        <a href="{{ route('model.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-900">&larr; Kembali ke Daftar Model</a>
        @if(!$model->is_active)
            <form action="{{ route('model.activate', $model) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition">
                    Aktifkan Model Ini
                </button>
            </form>
        @else
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Model Sedang Aktif
            </span>
        @endif
    </div>

    <!-- Metrik Evaluasi Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Akurasi Pengujian -->
        <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Akurasi Pengujian</span>
            <p class="text-3xl font-extrabold text-gray-900 mt-2">
                {{ isset($confusionMatrix['accuracy']) ? $confusionMatrix['accuracy'] . '%' : ($model->akurasi_testing !== null ? $model->akurasi_testing . '%' : 'N/A') }}
            </p>
            <p class="text-[11px] text-gray-400 mt-1">Berdasarkan data testing tersimpan</p>
        </div>

        <!-- Precision -->
        <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Precision</span>
            <p class="text-3xl font-extrabold text-gray-900 mt-2">
                {{ $confusionMatrix ? $confusionMatrix['precision'] . '%' : 'N/A' }}
            </p>
            <p class="text-[11px] text-gray-400 mt-1">Ketepatan klasifikasi kelas Cerai</p>
        </div>

        <!-- Recall -->
        <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Recall / Sensitivitas</span>
            <p class="text-3xl font-extrabold text-gray-900 mt-2">
                {{ $confusionMatrix ? $confusionMatrix['recall'] . '%' : 'N/A' }}
            </p>
            <p class="text-[11px] text-gray-400 mt-1">Cakupan kasus Cerai terdeteksi</p>
        </div>

        <!-- F1 Score -->
        <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">F1-Score</span>
            <p class="text-3xl font-extrabold text-gray-900 mt-2">
                {{ $confusionMatrix ? $confusionMatrix['f1_score'] . '%' : 'N/A' }}
            </p>
            <p class="text-[11px] text-gray-400 mt-1">Harmoni Precision dan Recall</p>
        </div>
    </div>

    <!-- Confusion Matrix & Ringkasan Parameter Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Confusion Matrix Table -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-1">Confusion Matrix (Data Pengujian)</h3>
            <p class="text-xs text-gray-400 mb-6">Tabel perbandingan nilai aktual dan hasil klasifikasi ensemble Random Forest</p>

            @if($confusionMatrix)
                <div class="overflow-x-auto">
                    <table class="w-full text-center text-xs">
                        <thead>
                            <tr>
                                <th class="p-3 bg-transparent"></th>
                                <th colspan="2" class="p-2 bg-gray-100 rounded-t-xl font-bold text-gray-900 uppercase tracking-wider">Klasifikasi Model</th>
                            </tr>
                            <tr class="text-gray-500 border-b border-gray-100">
                                <th class="p-3 text-left font-bold text-gray-900 uppercase">Aktual Data</th>
                                <th class="p-3 font-semibold text-rose-700 bg-rose-50/50">Cerai</th>
                                <th class="p-3 font-semibold text-emerald-700 bg-emerald-50/50">Tidak Cerai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td class="p-3 text-left font-semibold text-rose-700 bg-rose-50/30">Cerai</td>
                                <td class="p-4 bg-rose-50/70 font-extrabold text-base text-rose-900">
                                    {{ $confusionMatrix['matrix']['TP'] }}
                                    <span class="block text-[10px] text-rose-500 font-normal">True Positive (TP)</span>
                                </td>
                                <td class="p-4 bg-gray-50 font-bold text-base text-gray-700">
                                    {{ $confusionMatrix['matrix']['FN'] }}
                                    <span class="block text-[10px] text-gray-400 font-normal">False Negative (FN)</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-3 text-left font-semibold text-emerald-700 bg-emerald-50/30">Tidak Cerai</td>
                                <td class="p-4 bg-gray-50 font-bold text-base text-gray-700">
                                    {{ $confusionMatrix['matrix']['FP'] }}
                                    <span class="block text-[10px] text-gray-400 font-normal">False Positive (FP)</span>
                                </td>
                                <td class="p-4 bg-emerald-50/70 font-extrabold text-base text-emerald-900">
                                    {{ $confusionMatrix['matrix']['TN'] }}
                                    <span class="block text-[10px] text-emerald-500 font-normal">True Negative (TN)</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 p-4 rounded-xl bg-gray-50 border border-gray-100 text-xs text-gray-600 flex justify-between">
                    <span>Total Sampel Uji: <strong>{{ $confusionMatrix['total'] }}</strong></span>
                    <span>Klasifikasi Benar: <strong>{{ $confusionMatrix['correct'] }}</strong></span>
                </div>
            @else
                <div class="p-8 text-center text-gray-400 text-xs">
                    Belum ada data pengujian (testing) di database untuk membuat Confusion Matrix.
                </div>
            @endif
        </div>

        <!-- Detail Konfigurasi Pohon -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Parameter Hutan Keputusan</h3>
                <p class="text-xs text-gray-400 mb-6">Rincian parameter pembuatan pohon dan sampel</p>

                <div class="space-y-4 text-xs">
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Jumlah Pohon Keputusan (n_trees):</span>
                        <span class="font-bold text-gray-900">{{ $model->jumlah_pohon }} Pohon</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Subset Fitur Terpilih (m):</span>
                        <span class="font-bold text-gray-900">m = &radic;p = &radic;4 = {{ $model->jumlah_fitur }} Fitur</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Sampel Data Pelatihan (N):</span>
                        <span class="font-bold text-gray-900">{{ $model->jumlah_data_training }} Baris Data</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Metode Penarikan Sampel:</span>
                        <span class="font-bold text-gray-900">Bootstrap (Dengan Pengembalian)</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Akurasi Data Pelatihan:</span>
                        <span class="font-bold text-gray-900">{{ $model->akurasi_training ?? 0 }}%</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <a href="{{ route('prediction.create') }}" class="w-full py-2.5 px-4 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition flex items-center justify-center gap-2">
                    Lakukan Uji Coba Klasifikasi dengan Model Ini
                </a>
            </div>
        </div>

    </div>

    <!-- Rincian Hasil Pengujian Per Baris -->
    @if($confusionMatrix && count($confusionMatrix['details']) > 0)
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900">Rincian Pengujian Kasus Nyata</h3>
                <p class="text-xs text-gray-400">Verifikasi satu per satu hasil voting pohon terhadap data aktual</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-400 uppercase tracking-wider">
                            <th class="py-3 px-6 font-semibold">No</th>
                            <th class="py-3 px-4 font-semibold">Usia</th>
                            <th class="py-3 px-4 font-semibold">Pendidikan</th>
                            <th class="py-3 px-4 font-semibold">Pekerjaan</th>
                            <th class="py-3 px-4 font-semibold">Pendapatan</th>
                            <th class="py-3 px-4 font-semibold">Aktual</th>
                            <th class="py-3 px-4 font-semibold">Klasifikasi RF</th>
                            <th class="py-3 px-4 font-semibold">Keyakinan</th>
                            <th class="py-3 px-6 font-semibold text-right">Kesesuaian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($confusionMatrix['details'] as $idx => $row)
                            <tr class="hover:bg-gray-50/50">
                                <td class="py-3 px-6 text-gray-400">{{ $idx + 1 }}</td>
                                <td class="py-3 px-4 font-bold text-gray-900">{{ $row['usia_menikah'] ?? '-' }} th</td>
                                <td class="py-3 px-4">{{ $row['pendidikan'] ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $row['pekerjaan'] ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $row['pendapatan'] ?? '-' }}</td>
                                <td class="py-3 px-4 font-semibold text-gray-700">{{ $row['actual'] }}</td>
                                <td class="py-3 px-4 font-bold text-gray-900">{{ $row['predicted'] }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $row['confidence'] }}%</td>
                                <td class="py-3 px-6 text-right">
                                    @if($row['correct'])
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                            <!-- Heroicon: check -->
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                            Sesuai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                            <!-- Heroicon: x-mark -->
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

