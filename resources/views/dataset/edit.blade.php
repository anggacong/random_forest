@extends('layouts.app')

@section('title', 'Edit Data')
@section('page_title', 'Perbarui Data Dataset')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm">
        <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-gray-900">Perbarui Data #{{ $dataset->id }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">Edit atribut data yang tersimpan di database</p>
            </div>
            <a href="{{ route('dataset.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-900">&larr; Kembali</a>
        </div>

        <form action="{{ route('dataset.update', $dataset) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Jenis Data (Training/Testing) -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Peruntukan Data</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="jenis_data" value="training" {{ $dataset->jenis_data == 'training' ? 'checked' : '' }} class="text-gray-900 focus:ring-gray-900">
                        <span class="text-xs font-bold text-gray-900">Data Pelatihan (Training)</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="jenis_data" value="testing" {{ $dataset->jenis_data == 'testing' ? 'checked' : '' }} class="text-gray-900 focus:ring-gray-900">
                        <span class="text-xs font-bold text-gray-900">Data Pengujian (Testing)</span>
                    </label>
                </div>
            </div>

            <!-- Usia Saat Menikah -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Usia Saat Menikah (Tahun)</label>
                <input type="number" name="usia_menikah" min="10" max="60" required
                       class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white"
                       value="{{ old('usia_menikah', $dataset->usia_menikah) }}">
            </div>

            <!-- Pendidikan -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pendidikan Terakhir</label>
                <select name="pendidikan" required class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                    @foreach(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2/S3'] as $pend)
                        <option value="{{ $pend }}" {{ (old('pendidikan', $dataset->pendidikan) == $pend) ? 'selected' : '' }}>{{ $pend }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Pekerjaan -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Status Pekerjaan</label>
                <select name="pekerjaan" required class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                    <option value="Bekerja" {{ (old('pekerjaan', $dataset->pekerjaan) == 'Bekerja') ? 'selected' : '' }}>Bekerja</option>
                    <option value="Tidak Bekerja" {{ (old('pekerjaan', $dataset->pekerjaan) == 'Tidak Bekerja') ? 'selected' : '' }}>Tidak Bekerja</option>
                </select>
            </div>

            <!-- Pendapatan -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Tingkat Pendapatan</label>
                <select name="pendapatan" required class="w-full px-4 py-2.5 rounded-xl text-xs border border-gray-200 focus:outline-none focus:border-gray-900 transition bg-white">
                    <option value="Rendah" {{ (old('pendapatan', $dataset->pendapatan) == 'Rendah') ? 'selected' : '' }}>Rendah</option>
                    <option value="Sedang" {{ (old('pendapatan', $dataset->pendapatan) == 'Sedang') ? 'selected' : '' }}>Sedang</option>
                    <option value="Tinggi" {{ (old('pendapatan', $dataset->pendapatan) == 'Tinggi') ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>

            <!-- Status Pernikahan (Label) -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Status Pernikahan (Label)</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="status_pernikahan" value="Cerai" {{ (old('status_pernikahan', $dataset->status_pernikahan) == 'Cerai') ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-600">
                        <span class="text-xs font-bold text-rose-700">Cerai</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-900 transition">
                        <input type="radio" name="status_pernikahan" value="Tidak Cerai" {{ (old('status_pernikahan', $dataset->status_pernikahan) == 'Tidak Cerai') ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-600">
                        <span class="text-xs font-bold text-emerald-700">Tidak Cerai</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                <a href="{{ route('dataset.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-black transition shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

