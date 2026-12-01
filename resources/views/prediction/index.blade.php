@extends('layouts.app')

@section('title', 'Riwayat Klasifikasi')
@section('page_title', 'Riwayat & Log Pengujian Klasifikasi')

@section('content')
<div class="space-y-6">

    <!-- Action Bar -->
    <div class="p-4 sm:p-5 rounded-3xl bg-white border border-slate-200/70 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            @if($activeModel)
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Model Aktif: {{ $activeModel->nama_model }} ({{ $activeModel->jumlah_pohon }} Pohon)
                </span>
            @else
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-orange-50 text-orange-700 border border-orange-200/70">
                    <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    Belum ada model yang diaktifkan
                </span>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($activeModel)
                <form action="{{ route('prediction.batch') }}" method="POST" onsubmit="return confirm('Jalankan klasifikasi otomatis untuk semua data pengujian (testing) di database?');">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-orange-500 text-white text-xs font-bold hover:bg-orange-600 transition shadow-sm shadow-orange-500/20">
                        <!-- Heroicon: play-circle -->
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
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
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-2xl bg-rose-50/60 border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-100/70 transition" title="Bersihkan Riwayat">
                        <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                        Bersihkan Riwayat
                    </button>
                </form>
            @endif

            <a href="{{ route('prediction.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-emerald-600 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-sm shadow-emerald-600/20">
                <!-- Heroicon: plus -->
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Uji Kasus Baru
            </a>
        </div>
    </div>

    <!-- Table Riwayat Klasifikasi -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-bold text-slate-900">Log Hasil Klasifikasi</h3>
                <p class="text-xs text-slate-400">Semua riwayat pengujian tersimpan lengkap di database</p>
            </div>
            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 w-fit">
                {{ $predictions->total() }} Riwayat
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-emerald-50/60 border-b border-emerald-100/80 text-emerald-900 uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-6 font-bold">Waktu Uji</th>
                        <th class="py-3.5 px-4 font-bold">Usia</th>
                        <th class="py-3.5 px-4 font-bold">Pendidikan</th>
                        <th class="py-3.5 px-4 font-bold">Pekerjaan</th>
                        <th class="py-3.5 px-4 font-bold">Pendapatan</th>
                        <th class="py-3.5 px-4 font-bold">Hasil Klasifikasi</th>
                        <th class="py-3.5 px-4 font-bold">Tingkat Keyakinan</th>
                        <th class="py-3.5 px-4 font-bold">Model Digunakan</th>
                        <th class="py-3.5 px-6 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($predictions as $p)
                        <tr class="hover:bg-emerald-50/30 transition">
                            <td class="py-4 px-6 text-slate-600">
                                {{ $p->created_at->format('d/m/Y H:i') }}
                                <span class="block text-[10px] text-slate-400">{{ $p->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-900">{{ $p->usia_menikah }} th</td>
                            <td class="py-4 px-4 font-semibold text-slate-700">{{ $p->pendidikan }}</td>
                            <td class="py-4 px-4 text-slate-600">{{ $p->pekerjaan }}</td>
                            <td class="py-4 px-4 text-slate-600">{{ $p->pendapatan }}</td>
                            <td class="py-4 px-4">
                                @if($p->hasil_prediksi == 'Cerai')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-rose-50 text-rose-700 border border-rose-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Cerai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Tidak Cerai
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-extrabold text-orange-600">{{ $p->confidence }}%</td>
                            <td class="py-4 px-4 text-slate-500">{{ $p->model->nama_model ?? '-' }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('prediction.show', $p) }}" 
                                       class="px-3.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 font-bold hover:bg-emerald-600 hover:text-white transition">
                                        Detail Voting
                                    </a>
                                    <form action="{{ route('prediction.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus riwayat klasifikasi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition" title="Hapus Riwayat">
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
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                Belum ada riwayat klasifikasi yang dijalankan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($predictions->hasPages())
            <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50/40">
                {{ $predictions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
