@extends('layouts.app')

@section('title', 'Riwayat Klasifikasi')
@section('page_title', 'Riwayat & Log Pengujian Klasifikasi')

@section('content')
<div class="space-y-6">

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            @if($activeModel)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Model Aktif: {{ $activeModel->nama_model }} ({{ $activeModel->jumlah_pohon }} Pohon)
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                    Belum ada model yang diaktifkan
                </span>
            @endif
        </div>

        <div class="flex items-center gap-2">
            @if($activeModel)
                <form action="{{ route('prediction.batch') }}" method="POST" onsubmit="return confirm('Jalankan klasifikasi otomatis untuk semua data pengujian (testing) di database?');">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <!-- Heroicon: play-circle -->
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z" />
                        </svg>
                        Uji Batch (Semua Data Testing)
                    </button>
                </form>
            @endif

            @if($predictions->total() > 0)
                <form action="{{ route('prediction.reset') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh log riwayat klasifikasi?');">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition" title="Bersihkan Riwayat">
                        <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                        Bersihkan Riwayat
                    </button>
                </form>
            @endif

            <a href="{{ route('prediction.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-900 text-xs font-semibold text-white hover:bg-black transition shadow-sm">
                <!-- Heroicon: plus -->
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Uji Kasus Baru
            </a>
        </div>
    </div>

    <!-- Table Riwayat Klasifikasi -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900">Log Hasil Klasifikasi</h3>
            <p class="text-xs text-gray-400">Semua riwayat pengujian tersimpan lengkap di database</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6 font-semibold">Waktu Uji</th>
                        <th class="py-3.5 px-4 font-semibold">Usia</th>
                        <th class="py-3.5 px-4 font-semibold">Pendidikan</th>
                        <th class="py-3.5 px-4 font-semibold">Pekerjaan</th>
                        <th class="py-3.5 px-4 font-semibold">Pendapatan</th>
                        <th class="py-3.5 px-4 font-semibold">Hasil Klasifikasi</th>
                        <th class="py-3.5 px-4 font-semibold">Tingkat Keyakinan</th>
                        <th class="py-3.5 px-4 font-semibold">Model Digunakan</th>
                        <th class="py-3.5 px-6 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($predictions as $p)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 text-gray-500">
                                {{ $p->created_at->format('d/m/Y H:i') }}
                                <span class="block text-[10px] text-gray-400">{{ $p->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-4 px-4 font-bold text-gray-900">{{ $p->usia_menikah }} th</td>
                            <td class="py-4 px-4 font-medium text-gray-700">{{ $p->pendidikan }}</td>
                            <td class="py-4 px-4 text-gray-600">{{ $p->pekerjaan }}</td>
                            <td class="py-4 px-4 text-gray-600">{{ $p->pendapatan }}</td>
                            <td class="py-4 px-4">
                                @if($p->hasil_prediksi == 'Cerai')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-rose-50 text-rose-700 border border-rose-100">
                                        Cerai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        Tidak Cerai
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-semibold text-gray-900">{{ $p->confidence }}%</td>
                            <td class="py-4 px-4 text-gray-500">{{ $p->model->nama_model ?? '-' }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('prediction.show', $p) }}" 
                                       class="px-3 py-1.5 rounded-xl bg-gray-50 text-gray-700 font-semibold hover:bg-gray-100 transition">
                                        Detail Voting
                                    </a>
                                    <form action="{{ route('prediction.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus riwayat klasifikasi ini?');">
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
                            <td colspan="9" class="py-12 text-center text-gray-400">
                                Belum ada riwayat klasifikasi yang dijalankan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($predictions->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $predictions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

