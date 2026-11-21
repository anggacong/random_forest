@extends('layouts.app')

@section('title', 'Dataset')
@section('page_title', 'Kelola Dataset (Pelatihan & Pengujian)')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <!-- Filter Tabs -->
        <div class="flex items-center gap-1 p-1 bg-gray-50 border border-gray-100 rounded-xl w-fit">
            <a href="{{ route('dataset.index') }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ !request('jenis_data') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">
                Semua Dataset ({{ $totalAll ?? 0 }})
            </a>
            <a href="{{ route('dataset.index', ['jenis_data' => 'training']) }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ request('jenis_data') == 'training' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">
                Pelatihan 80% ({{ $totalTraining ?? 0 }})
            </a>
            <a href="{{ route('dataset.index', ['jenis_data' => 'testing']) }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ request('jenis_data') == 'testing' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">
                Pengujian 20% ({{ $totalTesting ?? 0 }})
            </a>
            @if(($totalRaw ?? 0) > 0)
                <a href="{{ route('dataset.index', ['jenis_data' => 'raw']) }}" 
                   class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ request('jenis_data') == 'raw' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">
                    Belum Dilatih ({{ $totalRaw }})
                </a>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2">
            <a href="{{ route('dataset.template') }}" 
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                <!-- Heroicon: arrow-down-tray -->
                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Unduh Format Excel
            </a>

            <button type="button" onclick="document.getElementById('modal-import').classList.remove('hidden')" 
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                <!-- Heroicon: arrow-up-tray -->
                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                Import Excel/CSV
            </button>

            <!-- Tombol Reset / Kelola Data -->
            <button type="button" onclick="document.getElementById('modal-reset').classList.remove('hidden')" 
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition" title="Reset Dataset">
                <!-- Heroicon: arrow-path -->
                <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                Reset Dataset
            </button>

            <a href="{{ route('dataset.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-900 text-xs font-semibold text-white hover:bg-black transition shadow-sm">
                <!-- Heroicon: plus -->
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Manual
            </a>
        </div>
    </div>

    <!-- Error Logs jika ada gagal import -->
    @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-100 text-xs text-rose-800 space-y-1">
            <p class="font-bold">Beberapa baris data gagal diimpor:</p>
            <ul class="list-disc pl-5 space-y-0.5 max-h-32 overflow-y-auto">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Data Table Container -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form action="{{ route('dataset.index') }}" method="GET" class="relative max-w-sm w-full">
                @if(request('jenis_data'))
                    <input type="hidden" name="jenis_data" value="{{ request('jenis_data') }}">
                @endif
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <!-- Heroicon: magnifying-glass -->
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari pendidikan, pekerjaan, status..." 
                       class="w-full pl-9 pr-4 py-2 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
            </form>

            <span class="text-xs text-gray-400">
                Menampilkan data tersimpan di database
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold">No</th>
                        <th class="py-3.5 px-4 font-semibold">Usia Menikah</th>
                        <th class="py-3.5 px-4 font-semibold">Pendidikan</th>
                        <th class="py-3.5 px-4 font-semibold">Pekerjaan</th>
                        <th class="py-3.5 px-4 font-semibold">Pendapatan</th>
                        <th class="py-3.5 px-4 font-semibold">Status Pernikahan</th>
                        <th class="py-3.5 px-4 font-semibold">Jenis Data</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($datasets as $index => $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 text-gray-400">{{ $datasets->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4 font-bold text-gray-900">{{ $item->usia_menikah }} tahun</td>
                            <td class="py-3.5 px-4 font-medium text-gray-700">{{ $item->pendidikan }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $item->pekerjaan }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $item->pendapatan }}</td>
                            <td class="py-3.5 px-4">
                                @if($item->status_pernikahan == 'Cerai')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold text-[11px] bg-rose-50 text-rose-700 border border-rose-100">
                                        Cerai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold text-[11px] bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        Tidak Cerai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($item->jenis_data == 'training')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-800">
                                        Pelatihan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700">
                                        Pengujian
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('dataset.edit', $item) }}" 
                                       class="p-1.5 text-gray-400 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition" 
                                       title="Edit">
                                        <!-- Heroicon: pencil -->
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('dataset.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data ini dari dataset?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus">
                                            <!-- Heroicon: trash -->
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
                            <td colspan="8" class="py-12 text-center text-gray-400">
                                <p class="text-sm font-semibold text-gray-700">Belum ada dataset tersimpan</p>
                                <p class="text-xs text-gray-400 mt-1">Gunakan tombol "Import Excel/CSV" atau "Tambah Manual" di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($datasets->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $datasets->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Import Excel Modern -->
<div id="modal-import" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-3xl border border-gray-100 p-6 sm:p-8 max-w-lg w-full shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-900">Import Seluruh Dataset</h3>
                <p class="text-xs text-gray-400 mt-0.5">Format didukung: .xlsx, .xls, .csv</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-import').classList.add('hidden')" class="p-1 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-100">
                <!-- Heroicon: x-mark -->
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('dataset.import') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf

            <!-- Penjelasan Partisi Otomatis 80:20 -->
            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 text-xs text-gray-600">
                <div class="flex items-center gap-2 font-bold text-gray-900 mb-1">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Partisi Otomatis (80% Pelatihan : 20% Pengujian)
                </div>
                <p class="text-[11px] text-gray-500 leading-relaxed">
                    Seluruh data dari file Excel akan diimpor sekaligus ke database. Saat Anda melatih model di menu <strong>Model & Training</strong>, sistem akan mengacak dan secara otomatis membagi <strong>80% untuk data pelatihan</strong> serta <strong>20% untuk data pengujian</strong>.
                </p>
            </div>

            <!-- Upload Area -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pilih File Excel/CSV:</label>
                <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center hover:border-gray-400 transition bg-gray-50/50">
                    <input type="file" name="file" required accept=".csv, .xlsx, .xls" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer">
                    <p class="text-[11px] text-gray-400 mt-2">Urutan kolom: Usia Menikah, Pendidikan, Pekerjaan, Pendapatan, Status Pernikahan</p>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('modal-import').classList.add('hidden')" class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition shadow-sm">
                    Import Semua Data
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reset Data -->
<div id="modal-reset" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-3xl border border-gray-100 p-6 sm:p-8 max-w-md w-full shadow-2xl relative">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Reset Dataset</h3>
                    <p class="text-xs text-gray-400">Pilih data yang ingin Anda kosongkan</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-reset').classList.add('hidden')" class="p-1 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('dataset.reset') }}" method="POST" class="mt-6 space-y-4" onsubmit="return confirm('PENTING: Data yang dihapus tidak dapat dipulihkan kembali. Lanjutkan?');">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pilih Sasaran Reset:</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="target" value="seed" checked class="text-gray-900 focus:ring-gray-900">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Reset ke Data Awal / Bawaan (Default Sample)</span>
                            <span class="block text-[11px] text-gray-500">Isi ulang otomatis dengan 20 Data Pelatihan + 8 Data Pengujian standar</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="target" value="all" class="text-rose-600 focus:ring-rose-600">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Kosongkan Semua Data (Total: {{ $totalAll ?? 0 }})</span>
                            <span class="block text-[11px] text-gray-400">Hapus bersih seluruh data (0 data di database)</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="target" value="training" class="text-rose-600 focus:ring-rose-600">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Hapus Hanya Data Pelatihan ({{ $totalTraining ?? 0 }})</span>
                            <span class="block text-[11px] text-gray-400">Hapus data training saja, data testing tetap ada</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="target" value="testing" class="text-rose-600 focus:ring-rose-600">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Hapus Hanya Data Pengujian ({{ $totalTesting ?? 0 }})</span>
                            <span class="block text-[11px] text-gray-400">Hapus data testing saja, data training tetap ada</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('modal-reset').classList.add('hidden')" class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 transition shadow-sm">
                    Ya, Reset Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
