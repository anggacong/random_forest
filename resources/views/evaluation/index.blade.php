@extends('layouts.app')

@section('title', 'Evaluasi Model')
@section('page_title', 'Evaluasi Kinerja Model Random Forest')

@section('content')
<div class="space-y-8">

    <!-- Filter & Model Selector Bar -->
    <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-1">Model Performance Analytics</span>
            <h2 class="text-lg font-bold text-gray-900">Evaluasi Model pada Data Pengujian (Testing)</h2>
            <p class="text-xs text-gray-500 mt-0.5">Pengujian objektif menggunakan sampel data 20% yang belum pernah dilihat oleh pohon Random Forest</p>
        </div>

        <form action="{{ route('evaluation.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <!-- Dropdown Pilihan Model -->
            <div class="flex items-center gap-2">
                <label class="text-xs text-gray-500 font-medium">Pilih Model:</label>
                <select name="model_id" onchange="this.form.submit()" 
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white text-gray-800">
                    @forelse($models as $m)
                        <option value="{{ $m->id }}" {{ ($model && $model->id == $m->id) ? 'selected' : '' }}>
                            {{ $m->nama_model }} ({{ $m->jumlah_pohon }} Pohon) {{ $m->is_active ? '★ Aktif' : '' }}
                        </option>
                    @empty
                        <option value="">Belum ada model</option>
                    @endforelse
                </select>
            </div>

            <!-- Badge Keterangan Sampel Uji -->
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-gray-50 border border-gray-100 text-gray-800">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                {{ $totalTesting }} Sampel Pengujian (20%)
            </span>
        </form>
    </div>

    @if(!$model)
        <div class="p-12 text-center rounded-3xl bg-white border border-gray-100 shadow-sm">
            <div class="w-12 h-12 rounded-2xl bg-gray-50 text-gray-400 mx-auto flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-900">Belum Ada Model Random Forest</h3>
            <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">Silakan buat dan latih model terlebih dahulu di menu Model & Training.</p>
            <div class="mt-4">
                <a href="{{ route('model.index') }}" class="px-4 py-2 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition">
                    Ke Halaman Model &rarr;
                </a>
            </div>
        </div>
    @else
        <!-- 4 Stat Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Akurasi -->
            <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Akurasi Pengujian</span>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold">Testing (20%)</span>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-3">
                    {{ $confusionMatrix ? $confusionMatrix['accuracy'] . '%' : 'N/A' }}
                </p>
                <div class="mt-3 flex items-center gap-1.5 text-xs text-gray-500">
                    <span class="font-medium text-gray-800">{{ $confusionMatrix['correct'] ?? 0 }} Benar</span>
                    <span>dari</span>
                    <span class="font-medium text-gray-800">{{ $confusionMatrix['total'] ?? 0 }} Sampel Uji</span>
                </div>
            </div>

            <!-- Presisi -->
            <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Presisi (Precision)</span>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-semibold">Kelas: Cerai</span>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-3">
                    {{ $confusionMatrix ? $confusionMatrix['precision'] . '%' : 'N/A' }}
                </p>
                <p class="text-xs text-gray-400 mt-3">
                    TP / (TP + FP)
                </p>
            </div>

            <!-- Recall -->
            <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Recall (Sensitivitas)</span>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-semibold">Kelas: Cerai</span>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-3">
                    {{ $confusionMatrix ? $confusionMatrix['recall'] . '%' : 'N/A' }}
                </p>
                <p class="text-xs text-gray-400 mt-3">
                    TP / (TP + FN)
                </p>
            </div>

            <!-- F1 Score -->
            <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">F1-Score</span>
                    <span class="text-[11px] font-semibold text-gray-400">Harmonic Mean</span>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-3">
                    {{ $confusionMatrix ? $confusionMatrix['f1_score'] . '%' : 'N/A' }}
                </p>
                <p class="text-xs text-gray-400 mt-3">
                    2 * (P * R) / (P + R)
                </p>
            </div>
        </div>

        <!-- Confusion Matrix Visual & Penjelasan Formula -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Confusion Matrix Table Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-base font-bold text-gray-900">Confusion Matrix</h3>
                    <span class="text-xs text-gray-400">Data Pengujian (Testing)</span>
                </div>
                <p class="text-xs text-gray-400 mb-6">Membandingkan status pernikahan riil terhadap klasifikasi pohon Random Forest</p>

                @if($confusionMatrix)
                    <div class="overflow-x-auto">
                        <table class="w-full text-center text-xs">
                            <thead>
                                <tr>
                                    <th class="p-3 bg-transparent"></th>
                                    <th colspan="2" class="p-2.5 bg-gray-100 rounded-t-2xl font-bold text-gray-900 uppercase tracking-wider">Klasifikasi Model</th>
                                </tr>
                                <tr class="border-b border-gray-100 text-gray-600">
                                    <th class="p-3 text-left font-bold text-gray-900 uppercase">Aktual Data</th>
                                    <th class="p-3 font-semibold text-rose-700 bg-rose-50/50">Cerai (+)</th>
                                    <th class="p-3 font-semibold text-emerald-700 bg-emerald-50/50">Tidak Cerai (-)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <td class="p-3 text-left font-semibold text-rose-700 bg-rose-50/30">Cerai (+)</td>
                                    <td class="p-5 bg-rose-50/70 font-black text-xl text-rose-900">
                                        {{ $confusionMatrix['matrix']['TP'] }}
                                        <span class="block text-[10px] text-rose-600 font-semibold mt-0.5">True Positive (TP)</span>
                                    </td>
                                    <td class="p-5 bg-gray-50/70 font-bold text-lg text-gray-700">
                                        {{ $confusionMatrix['matrix']['FN'] }}
                                        <span class="block text-[10px] text-gray-400 font-medium mt-0.5">False Negative (FN)</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3 text-left font-semibold text-emerald-700 bg-emerald-50/30">Tidak Cerai (-)</td>
                                    <td class="p-5 bg-gray-50/70 font-bold text-lg text-gray-700">
                                        {{ $confusionMatrix['matrix']['FP'] }}
                                        <span class="block text-[10px] text-gray-400 font-medium mt-0.5">False Positive (FP)</span>
                                    </td>
                                    <td class="p-5 bg-emerald-50/70 font-black text-xl text-emerald-900">
                                        {{ $confusionMatrix['matrix']['TN'] }}
                                        <span class="block text-[10px] text-emerald-600 font-semibold mt-0.5">True Negative (TN)</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 p-4 rounded-2xl bg-gray-50 border border-gray-100 text-xs text-gray-600 grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-gray-400 block text-[11px]">Total Kasus Uji:</span>
                            <span class="font-bold text-gray-900 text-sm">{{ $confusionMatrix['total'] }} Kasus</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[11px]">Klasifikasi Akurat:</span>
                            <span class="font-bold text-emerald-700 text-sm">{{ $confusionMatrix['correct'] }} Kasus</span>
                        </div>
                    </div>
                @else
                    <div class="p-8 text-center text-gray-400 text-xs">
                        Tidak ada data pengujian yang tersedia di database.
                    </div>
                @endif
            </div>

            <!-- Penjelasan Metrik & Rumus Detail -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-1">Rincian Perhitungan Matematis</h3>
                    <p class="text-xs text-gray-400 mb-6">Formula metrik evaluasi klasifikasi biner pada kasus pernikahan dini</p>

                    <div class="space-y-4 text-xs">
                        <!-- Akurasi -->
                        <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100">
                            <div class="flex items-center justify-between font-bold text-gray-900 mb-1">
                                <span>Akurasi (Accuracy)</span>
                                <span>{{ $confusionMatrix['accuracy'] ?? 0 }}%</span>
                            </div>
                            <p class="text-gray-500 text-[11px] font-mono">Formula: (TP + TN) / (TP + TN + FP + FN)</p>
                            <p class="text-gray-500 text-[11px] mt-1">Mengukur rasio kebenaran klasifikasi secara menyeluruh.</p>
                        </div>

                        <!-- Presisi -->
                        <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100">
                            <div class="flex items-center justify-between font-bold text-gray-900 mb-1">
                                <span>Presisi (Precision)</span>
                                <span>{{ $confusionMatrix['precision'] ?? 0 }}%</span>
                            </div>
                            <p class="text-gray-500 text-[11px] font-mono">Formula: TP / (TP + FP)</p>
                            <p class="text-gray-500 text-[11px] mt-1">Tingkat akurasi saat sistem mengklasifikasi bahwa kasus tersebut akan bercerai.</p>
                        </div>

                        <!-- Recall -->
                        <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100">
                            <div class="flex items-center justify-between font-bold text-gray-900 mb-1">
                                <span>Recall / Sensitivitas</span>
                                <span>{{ $confusionMatrix['recall'] ?? 0 }}%</span>
                            </div>
                            <p class="text-gray-500 text-[11px] font-mono">Formula: TP / (TP + FN)</p>
                            <p class="text-gray-500 text-[11px] mt-1">Proporsi kasus yang sebenarnya bercerai dan berhasil dideteksi oleh Random Forest.</p>
                        </div>

                        <!-- F1-Score -->
                        <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100">
                            <div class="flex items-center justify-between font-bold text-gray-900 mb-1">
                                <span>F1-Score</span>
                                <span>{{ $confusionMatrix['f1_score'] ?? 0 }}%</span>
                            </div>
                            <p class="text-gray-500 text-[11px] font-mono">Formula: 2 * (Precision * Recall) / (Precision + Recall)</p>
                            <p class="text-gray-500 text-[11px] mt-1">Keseimbangan harmonik antara Presisi dan Recall, ideal untuk data tidak seimbang.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                    <span>Model: {{ $model->nama_model }}</span>
                    <span>m = &radic;4 = 2 Fitur per Split</span>
                </div>
            </div>

        </div>

        <!-- Tabel Rincian Metrik Evaluasi -->
        @if($confusionMatrix)
        @php
            $m = $confusionMatrix['matrix'];
            $acc_num   = $m['TP'] + $m['TN'];
            $acc_den   = $m['TP'] + $m['TN'] + $m['FP'] + $m['FN'];
            $prec_num  = $m['TP'];
            $prec_den  = $m['TP'] + $m['FP'];
            $rec_num   = $m['TP'];
            $rec_den   = $m['TP'] + $m['FN'];
            $spec_num  = $m['TN'];
            $spec_den  = $m['TN'] + $m['FP'];

            $acc_pct   = $confusionMatrix['accuracy'];
            $prec_pct  = $confusionMatrix['precision'];
            $rec_pct   = $confusionMatrix['recall'];
            $f1_pct    = $confusionMatrix['f1_score'];
            $spec_pct  = $spec_den > 0 ? round($m['TN'] / $spec_den * 100, 2) : 0;
            $macro_avg = round(($acc_pct + $prec_pct + $rec_pct + $f1_pct + $spec_pct) / 5, 2);

            $interpret = fn($pct) => $pct >= 80 ? ['Sangat Baik','text-emerald-700','bg-emerald-50']
                                   : ($pct >= 60 ? ['Baik','text-blue-700','bg-blue-50']
                                   : ($pct >= 40 ? ['Cukup','text-amber-700','bg-amber-50']
                                   : ['Kurang','text-rose-700','bg-rose-50']));
        @endphp

        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <div class="mb-5">
                <h3 class="text-base font-bold text-gray-900">Tabel Rincian Metrik Evaluasi</h3>
                <p class="text-xs text-gray-400 mt-0.5">Ringkasan lengkap semua metrik kinerja model beserta nilai perhitungan dan persentase</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="bg-gray-50 border border-gray-100 text-gray-500 uppercase tracking-wider text-[11px]">
                            <th class="py-3 px-4 font-semibold rounded-tl-xl w-6">No</th>
                            <th class="py-3 px-4 font-semibold">Metrik</th>
                            <th class="py-3 px-4 font-semibold">Kelas</th>
                            <th class="py-3 px-4 font-semibold text-center">Nilai Perhitungan</th>
                            <th class="py-3 px-4 font-semibold text-center">Persentase (%)</th>
                            <th class="py-3 px-4 font-semibold">Rumus</th>
                            <th class="py-3 px-4 font-semibold rounded-tr-xl text-center">Interpretasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">

                        {{-- 1: Akurasi --}}
                        @php [$label, $tc, $bc] = $interpret($acc_pct); @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4 text-gray-400 font-medium">1</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900">Akurasi</span>
                                <span class="block text-[11px] text-gray-400 font-normal">Accuracy</span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-500 italic text-[11px]">Semua Kelas</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-mono font-semibold text-gray-900">{{ $acc_num }} / {{ $acc_den }}</span>
                                <span class="block text-[10px] text-gray-400">(TP+TN) / Total</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-lg font-extrabold text-gray-900">{{ $acc_pct }}%</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-gray-500 text-[11px]">(TP+TN) / (TP+TN+FP+FN)</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold {{ $bc }} {{ $tc }}">{{ $label }}</span>
                            </td>
                        </tr>

                        {{-- 2: Presisi --}}
                        @php [$label, $tc, $bc] = $interpret($prec_pct); @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4 text-gray-400 font-medium">2</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900">Presisi</span>
                                <span class="block text-[11px] text-gray-400 font-normal">Precision</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700">Cerai (+)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-mono font-semibold text-gray-900">{{ $prec_num }} / {{ $prec_den > 0 ? $prec_den : 0 }}</span>
                                <span class="block text-[10px] text-gray-400">TP / (TP+FP)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-lg font-extrabold text-gray-900">{{ $prec_pct }}%</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-gray-500 text-[11px]">TP / (TP + FP)</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold {{ $bc }} {{ $tc }}">{{ $label }}</span>
                            </td>
                        </tr>

                        {{-- 3: Recall --}}
                        @php [$label, $tc, $bc] = $interpret($rec_pct); @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4 text-gray-400 font-medium">3</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900">Recall</span>
                                <span class="block text-[11px] text-gray-400 font-normal">Sensitivitas</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700">Cerai (+)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-mono font-semibold text-gray-900">{{ $rec_num }} / {{ $rec_den > 0 ? $rec_den : 0 }}</span>
                                <span class="block text-[10px] text-gray-400">TP / (TP+FN)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-lg font-extrabold text-gray-900">{{ $rec_pct }}%</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-gray-500 text-[11px]">TP / (TP + FN)</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold {{ $bc }} {{ $tc }}">{{ $label }}</span>
                            </td>
                        </tr>

                        {{-- 4: F1-Score --}}
                        @php [$label, $tc, $bc] = $interpret($f1_pct); @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4 text-gray-400 font-medium">4</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900">F1-Score</span>
                                <span class="block text-[11px] text-gray-400 font-normal">Harmonic Mean</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700">Cerai (+)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-mono text-gray-500 text-[11px]">2×(P×R)/(P+R)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-lg font-extrabold text-gray-900">{{ $f1_pct }}%</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-gray-500 text-[11px]">2×(P×R) / (P+R)</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold {{ $bc }} {{ $tc }}">{{ $label }}</span>
                            </td>
                        </tr>

                        {{-- 5: Spesifisitas --}}
                        @php [$label, $tc, $bc] = $interpret($spec_pct); @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4 text-gray-400 font-medium">5</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900">Spesifisitas</span>
                                <span class="block text-[11px] text-gray-400 font-normal">Specificity</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700">Tidak Cerai (−)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-mono font-semibold text-gray-900">{{ $spec_num }} / {{ $spec_den > 0 ? $spec_den : 0 }}</span>
                                <span class="block text-[10px] text-gray-400">TN / (TN+FP)</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-lg font-extrabold text-gray-900">{{ $spec_pct }}%</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-gray-500 text-[11px]">TN / (TN + FP)</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold {{ $bc }} {{ $tc }}">{{ $label }}</span>
                            </td>
                        </tr>

                        {{-- Rata-rata Macro Avg --}}
                        @php [$label, $tc, $bc] = $interpret($macro_avg); @endphp
                        <tr class="bg-gray-900 text-white">
                            <td class="py-4 px-4 text-gray-500 font-medium rounded-bl-xl">—</td>
                            <td class="py-4 px-4" colspan="2">
                                <span class="font-extrabold text-white text-sm">Rata-rata (Macro Avg)</span>
                                <span class="block text-[11px] text-gray-400 font-normal">Rata-rata dari 5 metrik evaluasi</span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="text-[10px] text-gray-400 font-mono">(Akurasi+Presisi+Recall+F1+Spesifisitas) / 5</span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <span class="text-2xl font-extrabold text-white">{{ $macro_avg }}%</span>
                            </td>
                            <td class="py-4 px-4 text-gray-400 text-[11px] font-mono">Avg(Acc, P, R, F1, Spec)</td>
                            <td class="py-4 px-4 text-center rounded-br-xl">
                                <span class="px-3 py-1 rounded-lg text-[11px] font-bold {{ $bc }} {{ $tc }}">{{ $label }}</span>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex flex-wrap gap-3 text-[11px]">
                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-semibold">≥ 80% — Sangat Baik</span>
                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold">60–79% — Baik</span>
                <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-semibold">40–59% — Cukup</span>
                <span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 font-semibold">&lt; 40% — Kurang</span>
            </div>
        </div>
        @endif

        <!-- Tabel Detail Hasil Klasifikasi Kasus Per Baris -->
        @if($confusionMatrix && count($confusionMatrix['details']) > 0)
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Rincian Data Uji & Hasil Voting</h3>
                        <p class="text-xs text-gray-400">Verifikasi satu per satu hasil voting pohon terhadap data pengujian riil</p>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                        {{ count($confusionMatrix['details']) }} Baris Kasus
                    </span>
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
                                <th class="py-3 px-4 font-semibold">Status Aktual</th>
                                <th class="py-3 px-4 font-semibold">Klasifikasi RF</th>
                                <th class="py-3 px-4 font-semibold">Keyakinan</th>
                                <th class="py-3 px-6 font-semibold text-right">Kesesuaian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($confusionMatrix['details'] as $idx => $row)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="py-3.5 px-6 text-gray-400">{{ $idx + 1 }}</td>
                                    <td class="py-3.5 px-4 font-bold text-gray-900">{{ $row['usia_menikah'] ?? '-' }} th</td>
                                    <td class="py-3.5 px-4 font-medium text-gray-700">{{ $row['pendidikan'] ?? '-' }}</td>
                                    <td class="py-3.5 px-4 text-gray-600">{{ $row['pekerjaan'] ?? '-' }}</td>
                                    <td class="py-3.5 px-4 text-gray-600">{{ $row['pendapatan'] ?? '-' }}</td>
                                    <td class="py-3.5 px-4">
                                        @if($row['actual'] == 'Cerai')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded font-semibold text-[11px] bg-rose-50 text-rose-700">
                                                Cerai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded font-semibold text-[11px] bg-emerald-50 text-emerald-700">
                                                Tidak Cerai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if($row['predicted'] == 'Cerai')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded font-bold text-[11px] bg-rose-100 text-rose-800">
                                                Cerai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded font-bold text-[11px] bg-emerald-100 text-emerald-800">
                                                Tidak Cerai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-gray-900">{{ $row['confidence'] }}%</td>
                                    <td class="py-3.5 px-6 text-right">
                                        @if($row['correct'])
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                                Tepat
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Salah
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
    @endif

</div>
@endsection

