@extends('layouts.app')

@section('title', 'Model Random Forest')
@section('page_title', 'Pelatihan Model & Evaluasi Pohon')

@section('content')
<div class="space-y-8">

    <!-- Grid: Training Action & Formula Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form Pelatihan Model Baru -->
        <div class="lg:col-span-2 p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <div class="mb-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-800 mb-2">
                    Training Stage
                </span>
                <h2 class="text-base sm:text-lg font-bold text-gray-900">Latih Model Random Forest Baru</h2>
                <p class="text-xs text-gray-400 mt-1">
                    Sistem akan mengambil data pelatihan, menerapkan bootstrap sampling, dan membuat sejumlah decision tree.
                </p>
            </div>

            <form action="{{ route('model.train') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama Model / Identifier</label>
                        <input type="text" name="nama_model" required placeholder="Contoh: RF-Pernikahan-v1" 
                               value="RF-Model-{{ date('Ymd-Hi') }}"
                               class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Jumlah Pohon (n_trees)</label>
                        <input type="number" name="jumlah_pohon" min="1" max="100" required value="10"
                               class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                        <span class="text-[11px] text-gray-400 mt-1 block">Rekomendasi: 10 - 50 pohon</span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4 text-xs">
                        <div>
                            <span class="text-gray-400 block text-[11px]">Total Dataset:</span>
                            <span class="font-bold text-gray-900">{{ $totalData ?? 0 }} Data</span>
                        </div>
                        <div class="h-6 w-px bg-gray-200"></div>
                        <div>
                            <span class="text-gray-400 block text-[11px]">Pelatihan (80%):</span>
                            <span class="font-bold text-emerald-700">{{ $trainingCount ?? 0 }} Data</span>
                        </div>
                        <div class="h-6 w-px bg-gray-200"></div>
                        <div>
                            <span class="text-gray-400 block text-[11px]">Pengujian (20%):</span>
                            <span class="font-bold text-blue-700">{{ $testingCount ?? 0 }} Data</span>
                        </div>
                    </div>

                    <button type="submit" 
                            {{ ($totalData ?? 0) < 5 ? 'disabled' : '' }}
                            class="px-5 py-2.5 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <!-- Heroicon: bolt -->
                        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                        Latih & Partisi Otomatis
                    </button>
                </div>
                @if(($totalData ?? 0) < 5)
                    <p class="text-xs text-rose-600">Minimal diperlukan 5 baris dataset di database untuk melatih model.</p>
                @else
                    <p class="text-[11px] text-gray-400 mt-1">Sistem otomatis mengacak dan mempartisi dataset menjadi 80% pelatihan dan 20% pengujian saat tombol ditekan.</p>
                @endif
            </form>
        </div>

        <!-- Spesifikasi Random Forest -->
        <div class="p-6 sm:p-8 rounded-3xl bg-gray-50 border border-gray-100 flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-1">Algoritma Ensembling</span>
                <h3 class="text-base font-bold text-gray-900 mb-3">Spesifikasi Random Forest</h3>

                <ul class="space-y-3 text-xs text-gray-600">
                    <li class="flex items-start gap-2">
                        <!-- Heroicon: check -->
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span><strong>Bootstrap Sampling:</strong> Pengambilan sampel acak dengan pengembalian (replacement) berukuran N.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span><strong>Feature Selection m = &radic;p:</strong> Pemilihan subset fitur acak berukuran &radic;4 = 2 fitur pada setiap node split.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span><strong>Gini Impurity:</strong> Penentuan threshold terbaik pada setiap split pohon keputusan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span><strong>Majority Voting:</strong> Hasil klasifikasi agregat diambil dari suara terbanyak seluruh pohon.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200/60 text-[11px] text-gray-400">
                Model yang disimpan dalam database dapat langsung digunakan untuk inferensi klasifikasi.
            </div>
        </div>

    </div>

    <!-- Tabel Riwayat Model yang Pernah Dilatih -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-900">Daftar Model Tersimpan</h3>
                <p class="text-xs text-gray-400">Model tersimpan lengkap dengan parameter pohon dan akurasi evaluasi</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6 font-semibold">Nama Model</th>
                        <th class="py-3.5 px-4 font-semibold">Jumlah Pohon</th>
                        <th class="py-3.5 px-4 font-semibold">Subset Fitur (m)</th>
                        <th class="py-3.5 px-4 font-semibold">Akurasi Training</th>
                        <th class="py-3.5 px-4 font-semibold">Akurasi Testing</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-6 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($models as $m)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-gray-900">
                                <a href="{{ route('model.show', $m) }}" class="hover:underline">
                                    {{ $m->nama_model }}
                                </a>
                                <span class="block text-[11px] text-gray-400 font-normal">Dibuat: {{ $m->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="py-4 px-4 font-semibold text-gray-700">{{ $m->jumlah_pohon }} Pohon</td>
                            <td class="py-4 px-4 text-gray-600">m = {{ $m->jumlah_fitur }} (&radic;4)</td>
                            <td class="py-4 px-4 font-bold text-gray-900">
                                {{ $m->akurasi_training !== null ? $m->akurasi_training . '%' : '-' }}
                            </td>
                            <td class="py-4 px-4 font-bold {{ $m->akurasi_testing >= 70 ? 'text-emerald-700' : 'text-gray-900' }}">
                                {{ $m->akurasi_testing !== null ? $m->akurasi_testing . '%' : 'N/A' }}
                            </td>
                            <td class="py-4 px-4">
                                @if($m->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif (Digunakan)
                                    </span>
                                @else
                                    <form action="{{ route('model.activate', $m) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-semibold text-gray-500 hover:text-gray-900 px-2.5 py-1 rounded-full border border-gray-200 hover:bg-gray-50 transition">
                                            Jadikan Aktif
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('model.show', $m) }}" class="px-3 py-1.5 rounded-xl bg-gray-50 text-gray-700 font-semibold hover:bg-gray-100 transition">
                                        Detail & Matrix
                                    </a>
                                    <form action="{{ route('model.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus model ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                Belum ada model yang dilatih. Gunakan form di atas untuk memulai pelatihan Random Forest.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($models->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $models->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

