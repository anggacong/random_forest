@extends('layouts.app')

@section('title', 'Preprocessing Data')
@section('page_title', 'Tahapan Preprocessing Data (Machine Learning Pipeline)')

@section('content')
<div class="space-y-8">

    <!-- Header Banner -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-900 text-white mb-2">
                Data Preparation Pipeline
            </span>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">Preprocessing & Transformasi Dataset</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
                Menjamin kualitas data masukan melalui 4 tahapan esensial: pemeriksaan integritas, penanganan nilai kosong (*missing value*), eliminasi data duplikat, dan enkoding variabel kategorikal menjadi representasi numerik untuk Random Forest.
            </p>
        </div>
        <div class="shrink-0 p-4 rounded-2xl bg-gray-50 border border-gray-100 text-center">
            <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block">Total Baris Dataset</span>
            <span class="text-3xl font-extrabold text-gray-900 block mt-1">{{ number_format($totalData) }}</span>
            <span class="text-[11px] text-emerald-600 font-semibold mt-1 block">Tersimpan di Database</span>
        </div>
    </div>

    <!-- 3 Pipeline Tahapan Utama Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        <!-- Tahap 1 -->
        <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
            <div class="flex items-center justify-between">
                <span class="w-7 h-7 rounded-lg bg-gray-900 text-white text-xs font-bold flex items-center justify-center">1</span>
                <span class="text-[11px] font-semibold text-gray-400 uppercase">Tahap 1</span>
            </div>
            <h3 class="text-sm font-bold text-gray-900 mt-3">Pemeriksaan Data</h3>
            <p class="text-xs text-gray-500 mt-1">Audit kelengkapan struktur 4 fitur prediktor dan 1 target label.</p>
            <div class="mt-4 pt-3 border-t border-gray-100 text-xs">
                <span class="text-gray-400">Status Atribut:</span>
                <span class="font-bold text-emerald-700 ml-1">5 Kolom Lengkap</span>
            </div>
        </div>

        <!-- Tahap 2 -->
        <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
            <div class="flex items-center justify-between">
                <span class="w-7 h-7 rounded-lg bg-gray-900 text-white text-xs font-bold flex items-center justify-center">2</span>
                <span class="text-[11px] font-semibold text-gray-400 uppercase">Tahap 2</span>
            </div>
            <h3 class="text-sm font-bold text-gray-900 mt-3">Penanganan Missing Value</h3>
            <p class="text-xs text-gray-500 mt-1">Deteksi dan eliminasi sel kosong, null, atau tidak logis pada seluruh record.</p>
            <div class="mt-4 pt-3 border-t border-gray-100 text-xs">
                <span class="text-gray-400">Total Nilai Kosong:</span>
                <span class="font-bold {{ $totalMissing > 0 ? 'text-rose-600' : 'text-emerald-700' }} ml-1">
                    {{ $totalMissing }} Data
                </span>
            </div>
        </div>

        <!-- Tahap 3 -->
        <div class="p-6 rounded-3xl bg-white border border-gray-100 shadow-sm hover:border-gray-200 transition">
            <div class="flex items-center justify-between">
                <span class="w-7 h-7 rounded-lg bg-gray-900 text-white text-xs font-bold flex items-center justify-center">3</span>
                <span class="text-[11px] font-semibold text-gray-400 uppercase">Tahap 3</span>
            </div>
            <h3 class="text-sm font-bold text-gray-900 mt-3">Transformasi Kategorikal</h3>
            <p class="text-xs text-gray-500 mt-1">Encoding teks ke skema numerik (Ordinal & Binary).</p>
            <div class="mt-4 pt-3 border-t border-gray-100 text-xs">
                <span class="text-gray-400">Skema:</span>
                <span class="font-bold text-gray-900 ml-1">Ordinal & Binary</span>
            </div>
        </div>
    </div>

    <!-- DETAIL TAHAP 1 & 2: Pemeriksaan & Missing Value -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Card 1 & 2: Missing Value Audit -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-base font-bold text-gray-900">1 & 2. Pemeriksaan & Penanganan Missing Value</h3>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $totalMissing > 0 ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                        {{ $totalMissing > 0 ? $totalMissing . ' Missing Value' : 'Data Bersih (0 Missing)' }}
                    </span>
                </div>
                <p class="text-xs text-gray-400 mb-6">Pengecekan integritas nilai kosong atau null pada masing-masing variabel prediktor dan label target.</p>

                <div class="space-y-3">
                    @foreach($missingValues as $col => $count)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-gray-50 border border-gray-100 text-xs">
                            <span class="font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $col) }}</span>
                            @if($count > 0)
                                <span class="font-bold text-rose-600">{{ $count }} Nilai Kosong</span>
                            @else
                                <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 text-[11px]">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    0 Missing (100% Valid)
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            @if($totalMissing > 0)
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <form action="{{ route('preprocessing.handle-missing') }}" method="POST" onsubmit="return confirm('Hapus semua baris data yang mengandung nilai kosong?');">
                        @csrf
                        <button type="submit" name="action" value="delete" class="w-full py-2.5 px-4 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 transition flex items-center justify-center gap-2">
                            Hapus Baris Data Kosong ({{ $totalMissing }} Data)
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Card 3: Karakteristik Data Responden Identik -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-base font-bold text-gray-900">3. Karakteristik Data Responden Identik</h3>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                        Dipertahankan (100% Utuh)
                    </span>
                </div>
                <p class="text-xs text-gray-400 mb-6">Penjelasan ilmiah mengapa data dengan kombinasi variabel identik tetap dipertahankan pada penelitian kasus pernikahan dini.</p>

                <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 text-xs space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Total Baris Responden:</span>
                        <span class="font-bold text-gray-900">{{ number_format($totalData) }} Data</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Responden dengan Profil Sama:</span>
                        <span class="font-bold text-gray-900">{{ $duplicatesCount }} Baris</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status Integritas Data:</span>
                        <span class="font-bold text-emerald-700">Tidak Dihapus (Sesuai Karakteristik Sosial)</span>
                    </div>
                </div>

                <div class="mt-4 p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100 text-xs text-emerald-950 leading-relaxed">
                    <p class="font-bold mb-1 flex items-center gap-1.5 text-emerald-900">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Justifikasi Metodologis:
                    </p>
                    <p class="text-[11px] text-emerald-800 leading-normal">
                        Dalam penelitian demografi sosial, sangat wajar jika beberapa responden memiliki atribut yang persis sama (misalnya: Usia 17, SMA, Bekerja, Sedang, Tidak Cerai). Menghapus baris data tersebut justru akan **merusak distribusi frekuensi dan probabilitas nyata populasi** di lapangan saat dilakukan *Bootstrap Sampling*.
                    </p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 text-xs text-gray-400 flex items-center justify-between">
                <span>Kebijakan Data: Utuh</span>
                <span>Random Forest Bootstrap Ready</span>
            </div>
        </div>
    </div>

    <!-- DETAIL TAHAP 4: Transformasi Data Kategorikal -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm space-y-6">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-1">Tahap 4</span>
            <h3 class="text-base font-bold text-gray-900">4. Aturan Transformasi Data Kategorikal (Encoding Rules)</h3>
            <p class="text-xs text-gray-400 mt-0.5">Pemetaan dari nilai teks mentah ke kode angka numerik agar dapat diproses oleh perhitungan Gini Impurity Random Forest.</p>
        </div>

        <!-- 4 Grid Rule Box -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($encodingRules as $varName => $rule)
                <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase block">{{ $rule['Tipe'] }}</span>
                        <h4 class="font-bold text-gray-900 text-sm mt-1 capitalize">{{ str_replace('_', ' ', $varName) }}</h4>
                        
                        <div class="mt-4 space-y-1.5 text-xs">
                            @foreach($rule['Rules'] as $raw => $encoded)
                                <div class="flex items-center justify-between p-1.5 bg-white rounded-lg border border-gray-100">
                                    <span class="text-gray-600 font-medium">{{ $raw }}</span>
                                    <span class="font-mono font-bold text-gray-900 px-2 py-0.5 bg-gray-100 rounded text-[11px]">&rarr; {{ $encoded }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tabel Perbandingan Sebelum & Sesudah Transformasi -->
        <div class="pt-4 border-t border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider">Contoh Hasil Transformasi Data (10 Baris Pertama)</h4>
                <span class="text-[11px] text-gray-400">Data Mentah &rarr; Data Numerik Terenkode</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-gray-100 rounded-2xl overflow-hidden">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 uppercase tracking-wider border-b border-gray-100">
                            <th class="py-3 px-4 font-bold">ID</th>
                            <th class="py-3 px-4 font-bold">Usia</th>
                            <th class="py-3 px-4 font-bold">Pendidikan (Raw &rarr; Encoded)</th>
                            <th class="py-3 px-4 font-bold">Pekerjaan (Raw &rarr; Encoded)</th>
                            <th class="py-3 px-4 font-bold">Pendapatan (Raw &rarr; Encoded)</th>
                            <th class="py-3 px-4 font-bold">Status (Raw &rarr; Encoded)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($sampleTransformed as $row)
                            <tr class="hover:bg-gray-50/50">
                                <td class="py-3 px-4 text-gray-400">#{{ $row['id'] }}</td>
                                <td class="py-3 px-4 font-bold text-gray-900">{{ $row['usia_menikah'] }} th</td>
                                <td class="py-3 px-4">
                                    <span class="text-gray-700">{{ $row['pendidikan_raw'] }}</span>
                                    <span class="font-mono font-bold text-blue-700 ml-1.5 px-1.5 py-0.5 bg-blue-50 rounded text-[10px]">[{{ $row['pendidikan_encoded'] }}]</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="text-gray-700">{{ $row['pekerjaan_raw'] }}</span>
                                    <span class="font-mono font-bold text-blue-700 ml-1.5 px-1.5 py-0.5 bg-blue-50 rounded text-[10px]">[{{ $row['pekerjaan_encoded'] }}]</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="text-gray-700">{{ $row['pendapatan_raw'] }}</span>
                                    <span class="font-mono font-bold text-blue-700 ml-1.5 px-1.5 py-0.5 bg-blue-50 rounded text-[10px]">[{{ $row['pendapatan_encoded'] }}]</span>
                                </td>
                                <td class="py-3 px-4">
                                    @if($row['status_raw'] == 'Cerai')
                                        <span class="text-rose-700 font-semibold">{{ $row['status_raw'] }}</span>
                                        <span class="font-mono font-bold text-rose-800 ml-1.5 px-1.5 py-0.5 bg-rose-50 rounded text-[10px]">[1]</span>
                                    @else
                                        <span class="text-emerald-700 font-semibold">{{ $row['status_raw'] }}</span>
                                        <span class="font-mono font-bold text-emerald-800 ml-1.5 px-1.5 py-0.5 bg-emerald-50 rounded text-[10px]">[0]</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-400">Belum ada data di database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

