@extends('layouts.app')

@section('title', 'Hasil Klasifikasi Kasus')
@section('page_title', 'Hasil Klasifikasi Random Forest')

@section('content')
<div class="space-y-8 max-w-4xl mx-auto">

    <!-- Top Action -->
    <div class="flex items-center justify-between">
        <a href="{{ route('prediction.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-900">&larr; Kembali ke Riwayat</a>
        <a href="{{ route('prediction.create') }}" class="px-4 py-2 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition">
            Uji Kasus Lain
        </a>
    </div>

    <!-- Result Banner Card Modern Putih -->
    <div class="p-8 sm:p-10 rounded-3xl bg-white border border-gray-100 shadow-sm relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 mb-3">
                    Status Klasifikasi Akhir
                </span>
                
                @if($prediction->hasil_prediksi == 'Cerai')
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-rose-600 tracking-tight flex items-center gap-3">
                        <!-- Heroicon: exclamation-triangle -->
                        <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                        Potensi Perceraian Tinggi
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-2 max-w-xl">
                        Berdasarkan ensemble voting dari pohon-pohon keputusan Random Forest, karakteristik pasangan pada kasus pernikahan dini ini diklasifikasikan mengarah pada status <strong>Cerai</strong>.
                    </p>
                @else
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-emerald-600 tracking-tight flex items-center gap-3">
                        <!-- Heroicon: check-badge -->
                        <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Potensi Pernikahan Langgeng (Tidak Cerai)
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-2 max-w-xl">
                        Berdasarkan mayoritas suara dari pohon Random Forest, karakteristik data menunjukkan kemungkinan besar status pernikahan <strong>Tidak Cerai</strong>.
                    </p>
                @endif
            </div>

            <!-- Confidence Circle / Card -->
            <div class="sm:text-right shrink-0 p-6 rounded-2xl bg-gray-50 border border-gray-100">
                <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider block">Keyakinan Model</span>
                <span class="text-4xl font-extrabold text-gray-900 block mt-1">{{ $prediction->confidence }}%</span>
                <span class="text-[11px] text-gray-500 mt-1 block">Tingkat Konsensus Voting</span>
            </div>
        </div>
    </div>

    <!-- Parameter Input Kasus -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm">
        <h3 class="text-base font-bold text-gray-900 mb-1">Karakteristik Data Kasus yang Diuji</h3>
        <p class="text-xs text-gray-400 mb-6">4 Fitur masukan yang diproses oleh algoritma</p>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                <span class="text-[11px] font-semibold text-gray-400 uppercase block">Usia Menikah</span>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $prediction->usia_menikah }} Tahun</p>
            </div>

            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                <span class="text-[11px] font-semibold text-gray-400 uppercase block">Pendidikan</span>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $prediction->pendidikan }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                <span class="text-[11px] font-semibold text-gray-400 uppercase block">Pekerjaan</span>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $prediction->pekerjaan }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100">
                <span class="text-[11px] font-semibold text-gray-400 uppercase block">Pendapatan</span>
                <p class="text-lg font-bold text-gray-900 mt-1">{{ $prediction->pendapatan }}</p>
            </div>
        </div>
    </div>

    <!-- Detail Voting Seluruh Pohon Keputusan -->
    @if($prediction->voting_detail && is_array($prediction->voting_detail))
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Rincian Voting Setiap Pohon (Ensemble Majority)</h3>
                    <p class="text-xs text-gray-400">Transparansi keputusan: suara yang diberikan oleh setiap decision tree individual</p>
                </div>
                <span class="text-xs font-semibold text-gray-700">
                    Total: {{ count($prediction->voting_detail) }} Pohon
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mt-4">
                @foreach($prediction->voting_detail as $treeKey => $vote)
                    <div class="p-3 rounded-2xl border {{ $vote == 'Cerai' ? 'bg-rose-50/40 border-rose-100' : 'bg-emerald-50/40 border-emerald-100' }} flex flex-col justify-between">
                        <span class="text-[11px] font-semibold text-gray-500 uppercase">{{ str_replace('_', ' ', $treeKey) }}</span>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs font-bold {{ $vote == 'Cerai' ? 'text-rose-700' : 'text-emerald-700' }}">
                                {{ $vote }}
                            </span>
                            @if($vote == 'Cerai')
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

