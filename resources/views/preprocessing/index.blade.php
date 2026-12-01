@extends('layouts.app')

@section('title', 'Preprocessing Data')
@section('page_title', 'Tahapan Preprocessing Data (Machine Learning Pipeline)')

@section('content')
<div class="space-y-8">

    <!-- Header Banner Hijau Segar & Aksen Orange -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
        <div class="pointer-events-none absolute -right-12 -top-12 w-44 h-44 rounded-full bg-emerald-50 blur-2xl"></div>
        <div class="relative z-10">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-orange-500 text-white shadow-sm shadow-orange-500/20 mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                Data Preparation Pipeline
            </span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Preprocessing & Transformasi Dataset</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                Menjamin kualitas data masukan melalui tahapan pemeriksaan integritas atribut, penanganan nilai kosong (<em>missing value</em>), penjagaan keutuhan profil responden, serta enkoding variabel kategorikal menjadi representasi numerik untuk Random Forest.
            </p>
        </div>

        <div class="relative z-10 shrink-0 p-5 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-center shadow-lg shadow-emerald-600/20 min-w-[180px]">
            <span class="text-[11px] font-bold text-emerald-100 uppercase tracking-wider block">Total Baris Dataset</span>
            <span class="text-3xl font-extrabold text-white block mt-1">{{ number_format($totalData) }}</span>
            <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-500 text-white">Tersimpan di Database</span>
        </div>
    </div>

    <!-- 3 Pipeline Tahapan Utama Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        <!-- Tahap 1 -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:border-emerald-200 hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white text-xs font-extrabold flex items-center justify-center shadow-sm shadow-emerald-600/20">1</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 uppercase">Tahap 1</span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mt-4">Pemeriksaan Data</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Audit kelengkapan struktur 4 fitur prediktor dan 1 target label.</p>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs flex items-center justify-between">
                <span class="text-slate-400">Status Atribut:</span>
                <span class="font-bold text-emerald-700">5 Kolom Lengkap</span>
            </div>
        </div>

        <!-- Tahap 2 -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:border-orange-200 hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-xl bg-orange-500 text-white text-xs font-extrabold flex items-center justify-center shadow-sm shadow-orange-500/20">2</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-orange-50 text-orange-700 uppercase">Tahap 2</span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mt-4">Penanganan Missing Value</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Deteksi dan eliminasi sel kosong, null, atau tidak logis pada seluruh record.</p>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs flex items-center justify-between">
                <span class="text-slate-400">Total Nilai Kosong:</span>
                <span class="font-bold {{ $totalMissing > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                    {{ $totalMissing }} Data
                </span>
            </div>
        </div>

        <!-- Tahap 3 -->
        <div class="p-6 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:border-emerald-200 hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white text-xs font-extrabold flex items-center justify-center shadow-sm shadow-emerald-600/20">3</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 uppercase">Tahap 3</span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mt-4">Transformasi Kategorikal</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Encoding teks ke skema numerik (Ordinal & Binary).</p>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs flex items-center justify-between">
                <span class="text-slate-400">Skema:</span>
                <span class="font-bold text-orange-600">Ordinal & Binary</span>
            </div>
        </div>
    </div>

    <!-- DETAIL TAHAP 1 & 2: Pemeriksaan & Missing Value -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Card 1 & 2: Missing Value Audit -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <h3 class="text-base font-bold text-slate-900">1 & 2. Pemeriksaan & Missing Value</h3>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $totalMissing > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' }}">
                        {{ $totalMissing > 0 ? $totalMissing . ' Missing Value' : 'Data Bersih (0 Missing)' }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mb-6">Pengecekan integritas nilai kosong atau null pada masing-masing variabel prediktor dan label target.</p>

                <div class="space-y-3">
                    @foreach($missingValues as $col => $count)
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/60 text-xs hover:border-emerald-200 transition">
                            <span class="font-semibold text-slate-700 capitalize">{{ str_replace('_', ' ', $col) }}</span>
                            @if($count > 0)
                                <span class="font-bold text-rose-600">{{ $count }} Nilai Kosong</span>
                            @else
                                <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700 text-[11px] px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-100">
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
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <form action="{{ route('preprocessing.handle-missing') }}" method="POST" onsubmit="return confirm('Hapus semua baris data yang mengandung nilai kosong?');">
                        @csrf
                        <button type="submit" name="action" value="delete" class="w-full py-2.5 px-4 rounded-2xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition flex items-center justify-center gap-2 shadow-sm">
                            Hapus Baris Data Kosong ({{ $totalMissing }} Data)
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Card 3: Karakteristik Data Responden Identik -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <h3 class="text-base font-bold text-slate-900">3. Karakteristik Data Responden Identik</h3>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                        Dipertahankan (100% Utuh)
                    </span>
                </div>
                <p class="text-xs text-slate-400 mb-6">Penjelasan ilmiah mengapa data dengan kombinasi variabel identik tetap dipertahankan pada penelitian kasus pernikahan dini.</p>

                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/60 text-xs space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Total Baris Responden:</span>
                        <span class="font-bold text-slate-900">{{ number_format($totalData) }} Data</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Responden dengan Profil Sama:</span>
                        <span class="px-2 py-0.5 rounded-md bg-orange-50 text-orange-700 font-bold border border-orange-200/60">{{ $duplicatesCount }} Baris</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Status Integritas Data:</span>
                        <span class="font-bold text-emerald-700">Tidak Dihapus (Sesuai Karakteristik Sosial)</span>
                    </div>
                </div>

                <div class="mt-4 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 text-xs text-emerald-950 leading-relaxed">
                    <p class="font-bold mb-1.5 flex items-center gap-1.5 text-emerald-900">
                        <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Justifikasi Metodologis:
                    </p>
                    <p class="text-[11px] text-emerald-900/85 leading-relaxed">
                        Dalam penelitian demografi sosial, sangat wajar jika beberapa responden memiliki atribut yang persis sama (misalnya: Usia 17, SMA, Bekerja, Sedang, Tidak Cerai). Menghapus baris data tersebut justru akan <strong>merusak distribusi frekuensi dan probabilitas nyata populasi</strong> di lapangan saat dilakukan <em>Bootstrap Sampling</em>.
                    </p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-400 flex items-center justify-between">
                <span>Kebijakan Data: <strong class="text-slate-600">Utuh</strong></span>
                <span class="font-semibold text-emerald-600">Random Forest Bootstrap Ready</span>
            </div>
        </div>
    </div>

    <!-- DETAIL TAHAP 4: Transformasi Data Kategorikal -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-orange-700 uppercase tracking-wider mb-1.5">Tahap 4</span>
                <h3 class="text-base font-bold text-slate-900">4. Aturan Transformasi Data Kategorikal (Encoding Rules)</h3>
                <p class="text-xs text-slate-400 mt-0.5">Pemetaan dari nilai teks mentah ke kode angka numerik agar dapat diproses oleh perhitungan Gini Impurity Random Forest.</p>
            </div>
        </div>

        <!-- 4 Grid Rule Box -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($encodingRules as $varName => $rule)
                <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/60 hover:border-emerald-200 transition flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $loop->even ? 'bg-orange-100 text-orange-700' : 'bg-emerald-100 text-emerald-700' }}">{{ $rule['Tipe'] }}</span>
                        <h4 class="font-bold text-slate-900 text-sm mt-2 capitalize">{{ str_replace('_', ' ', $varName) }}</h4>
                        
                        <div class="mt-4 space-y-1.5 text-xs">
                            @foreach($rule['Rules'] as $raw => $encoded)
                                <div class="flex items-center justify-between p-2 bg-white rounded-xl border border-slate-200/60">
                                    <span class="text-slate-600 font-medium">{{ $raw }}</span>
                                    <span class="font-mono font-bold text-emerald-700 px-2 py-0.5 bg-emerald-50 border border-emerald-100 rounded-lg text-[11px]">&rarr; {{ $encoded }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tabel Perbandingan Sebelum & Sesudah Transformasi -->
        <div class="pt-5 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <h4 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Contoh Hasil Transformasi Data (10 Baris Pertama)</h4>
                <span class="text-[11px] font-semibold text-orange-600 bg-orange-50 px-2.5 py-1 rounded-full border border-orange-100 w-fit">Data Mentah &rarr; Data Numerik Terenkode</span>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200/70">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-emerald-50/60 text-emerald-900 uppercase tracking-wider border-b border-emerald-100 text-[11px]">
                            <th class="py-3.5 px-4 font-bold">ID</th>
                            <th class="py-3.5 px-4 font-bold">Usia</th>
                            <th class="py-3.5 px-4 font-bold">Pendidikan (Raw &rarr; Encoded)</th>
                            <th class="py-3.5 px-4 font-bold">Pekerjaan (Raw &rarr; Encoded)</th>
                            <th class="py-3.5 px-4 font-bold">Pendapatan (Raw &rarr; Encoded)</th>
                            <th class="py-3.5 px-4 font-bold">Status (Raw &rarr; Encoded)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($sampleTransformed as $row)
                            <tr class="hover:bg-emerald-50/30 transition">
                                <td class="py-3.5 px-4 text-slate-400 font-medium">#{{ $row['id'] }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $row['usia_menikah'] }} th</td>
                                <td class="py-3.5 px-4">
                                    <span class="text-slate-700 font-medium">{{ $row['pendidikan_raw'] }}</span>
                                    <span class="font-mono font-bold text-orange-700 ml-1.5 px-2 py-0.5 bg-orange-50 border border-orange-200/60 rounded-md text-[10px]">[{{ $row['pendidikan_encoded'] }}]</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-slate-700 font-medium">{{ $row['pekerjaan_raw'] }}</span>
                                    <span class="font-mono font-bold text-orange-700 ml-1.5 px-2 py-0.5 bg-orange-50 border border-orange-200/60 rounded-md text-[10px]">[{{ $row['pekerjaan_encoded'] }}]</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-slate-700 font-medium">{{ $row['pendapatan_raw'] }}</span>
                                    <span class="font-mono font-bold text-orange-700 ml-1.5 px-2 py-0.5 bg-orange-50 border border-orange-200/60 rounded-md text-[10px]">[{{ $row['pendapatan_encoded'] }}]</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($row['status_raw'] == 'Cerai')
                                        <span class="text-rose-700 font-semibold">{{ $row['status_raw'] }}</span>
                                        <span class="font-mono font-bold text-rose-800 ml-1.5 px-2 py-0.5 bg-rose-50 border border-rose-200/60 rounded-md text-[10px]">[1]</span>
                                    @else
                                        <span class="text-emerald-700 font-semibold">{{ $row['status_raw'] }}</span>
                                        <span class="font-mono font-bold text-emerald-800 ml-1.5 px-2 py-0.5 bg-emerald-50 border border-emerald-200/60 rounded-md text-[10px]">[0]</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data di database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
