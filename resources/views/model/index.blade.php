@extends('layouts.app')

@section('title', 'Model Random Forest')
@section('page_title', 'Pelatihan Model & Evaluasi Pohon')

@section('content')
<div class="space-y-8">

    <!-- Grid: Training Action & Formula Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form Pelatihan Model Baru -->
        <div class="lg:col-span-2 p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/70 shadow-sm flex flex-col justify-between">
            <div>
                <div class="mb-6">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-orange-100 text-orange-700 mb-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                        Training Stage
                    </span>
                    <h2 class="text-base sm:text-xl font-extrabold text-slate-900">Latih Model Random Forest Baru</h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Sistem akan mengambil data pelatihan, menerapkan bootstrap sampling, dan membentuk sejumlah decision tree.
                    </p>
                </div>

                <form action="{{ route('model.train') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Model / Identifier</label>
                            <input type="text" name="nama_model" required placeholder="Contoh: RF-Pernikahan-v1" 
                                   value="RF-Model-{{ date('Ymd-Hi') }}"
                                   class="w-full px-4 py-3 rounded-2xl text-xs border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition bg-slate-50/50 focus:bg-white">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jumlah Pohon (n_trees)</label>
                            <input type="number" name="jumlah_pohon" min="1" max="100" required value="10"
                                   class="w-full px-4 py-3 rounded-2xl text-xs border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition bg-slate-50/50 focus:bg-white">
                            <span class="text-[11px] text-slate-400 mt-1.5 block">Rekomendasi: <strong class="text-orange-600">10 - 50 pohon</strong></span>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-200/70 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-4 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[11px]">Total Dataset:</span>
                                <span class="font-extrabold text-slate-900">{{ $totalData ?? 0 }} Data</span>
                            </div>
                            <div class="h-7 w-px bg-slate-200"></div>
                            <div>
                                <span class="text-slate-400 block text-[11px]">Pelatihan (80%):</span>
                                <span class="font-extrabold text-emerald-700">{{ $trainingCount ?? 0 }} Data</span>
                            </div>
                            <div class="h-7 w-px bg-slate-200"></div>
                            <div>
                                <span class="text-slate-400 block text-[11px]">Pengujian (20%):</span>
                                <span class="font-extrabold text-orange-600">{{ $testingCount ?? 0 }} Data</span>
                            </div>
                        </div>

                        <button type="submit" 
                                {{ ($totalData ?? 0) < 5 ? 'disabled' : '' }}
                                class="px-5 py-3 rounded-2xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition-all shadow-md shadow-emerald-600/20 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                            <!-- Heroicon: bolt -->
                            <svg class="w-4 h-4 text-orange-300" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                            Latih & Partisi Otomatis
                        </button>
                    </div>
                    @if(($totalData ?? 0) < 5)
                        <p class="text-xs font-semibold text-rose-600">Minimal diperlukan 5 baris dataset di database untuk melatih model.</p>
                    @else
                        <p class="text-[11px] text-slate-400">Sistem otomatis mengacak secara terstratifikasi dan mempartisi dataset menjadi 80% pelatihan dan 20% pengujian saat tombol ditekan.</p>
                    @endif
                </form>
            </div>
        </div>

        <!-- Spesifikasi Random Forest (Card Hijau Segar) -->
        <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 text-white flex flex-col justify-between relative overflow-hidden shadow-lg shadow-emerald-900/10">
            <div class="pointer-events-none absolute -top-12 -right-12 w-36 h-36 rounded-full bg-orange-400/20 blur-2xl"></div>
            <div class="relative z-10">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-500 text-white uppercase tracking-wider mb-2.5">Algoritma Ensembling</span>
                <h3 class="text-base font-extrabold text-white mb-4">Spesifikasi Random Forest</h3>

                <ul class="space-y-3 text-xs text-emerald-50/95">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-lg bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-orange-300" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </span>
                        <span><strong class="text-white">Bootstrap Sampling:</strong> Pengambilan sampel acak seimbang (balanced) dengan pengembalian.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-lg bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-orange-300" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </span>
                        <span><strong class="text-white">Feature Selection m = &radic;p:</strong> Pemilihan subset fitur acak berukuran &radic;4 = 2 fitur pada tiap node split.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-lg bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-orange-300" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </span>
                        <span><strong class="text-white">Gini Impurity:</strong> Penentuan threshold terbaik pada setiap split pohon keputusan.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-lg bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-orange-300" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </span>
                        <span><strong class="text-white">Majority Voting:</strong> Hasil klasifikasi diambil dari suara terbanyak seluruh pohon.</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10 mt-6 pt-4 border-t border-white/15 text-[11px] text-emerald-100/80">
                Model yang tersimpan dalam database dapat langsung diaktifkan untuk inferensi klasifikasi.
            </div>
        </div>

    </div>

    <!-- Tabel Riwayat Model yang Pernah Dilatih -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Model Tersimpan</h3>
                <p class="text-xs text-slate-400">Model tersimpan lengkap dengan parameter pohon dan akurasi evaluasi</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 w-fit">
                {{ $models->total() }} Model Tersimpan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-emerald-50/60 border-b border-emerald-100/80 text-emerald-900 uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-6 font-bold">Nama Model</th>
                        <th class="py-3.5 px-4 font-bold">Jumlah Pohon</th>
                        <th class="py-3.5 px-4 font-bold">Subset Fitur (m)</th>
                        <th class="py-3.5 px-4 font-bold">Akurasi Training</th>
                        <th class="py-3.5 px-4 font-bold">Akurasi Testing</th>
                        <th class="py-3.5 px-4 font-bold">Status</th>
                        <th class="py-3.5 px-6 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($models as $m)
                        <tr class="hover:bg-emerald-50/30 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                <a href="{{ route('model.show', $m) }}" class="hover:text-emerald-700 transition">
                                    {{ $m->nama_model }}
                                </a>
                                <span class="block text-[11px] text-slate-400 font-normal mt-0.5">Dibuat: {{ $m->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-orange-50 text-orange-700 border border-orange-200/60">
                                    {{ $m->jumlah_pohon }} Pohon
                                </span>
                            </td>
                            <td class="py-4 px-4 font-mono text-slate-600">m = {{ $m->jumlah_fitur }} (&radic;4)</td>
                            <td class="py-4 px-4 font-bold text-slate-800">
                                {{ $m->akurasi_training !== null ? $m->akurasi_training . '%' : '-' }}
                            </td>
                            <td class="py-4 px-4 font-extrabold {{ $m->akurasi_testing >= 70 ? 'text-emerald-600' : 'text-orange-600' }}">
                                {{ $m->akurasi_testing !== null ? $m->akurasi_testing . '%' : 'N/A' }}
                            </td>
                            <td class="py-4 px-4">
                                @if($m->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Aktif (Digunakan)
                                    </span>
                                @else
                                    <form action="{{ route('model.activate', $m) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-bold text-slate-600 hover:text-emerald-700 px-3 py-1 rounded-full border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50 transition">
                                            Jadikan Aktif
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('model.show', $m) }}" class="px-3.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 font-bold hover:bg-emerald-600 hover:text-white transition">
                                        Detail & Matrix
                                    </a>
                                    <form action="{{ route('model.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus model ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition" title="Hapus Model">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Belum ada model yang dilatih. Gunakan form di atas untuk memulai pelatihan Random Forest.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($models->hasPages())
            <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50/40">
                {{ $models->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
