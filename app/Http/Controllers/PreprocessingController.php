<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreprocessingController extends Controller
{
    public function index()
    {
        $totalData = Dataset::count();

        // 1. Pemeriksaan Data: Missing / Incomplete Values per Kolom
        $missingValues = [
            'usia_menikah' => Dataset::whereNull('usia_menikah')->orWhere('usia_menikah', '<=', 0)->count(),
            'pendidikan' => Dataset::whereNull('pendidikan')->orWhere('pendidikan', '')->count(),
            'pekerjaan' => Dataset::whereNull('pekerjaan')->orWhere('pekerjaan', '')->count(),
            'pendapatan' => Dataset::whereNull('pendapatan')->orWhere('pendapatan', '')->count(),
            'status_pernikahan' => Dataset::whereNull('status_pernikahan')->orWhere('status_pernikahan', '')->count(),
        ];
        $totalMissing = array_sum($missingValues);

        // 2. Pemeriksaan Data Duplikat
        $duplicatesCount = DB::table('datasets')
            ->select('usia_menikah', 'pendidikan', 'pekerjaan', 'pendapatan', 'status_pernikahan', DB::raw('COUNT(*) as count'))
            ->groupBy('usia_menikah', 'pendidikan', 'pekerjaan', 'pendapatan', 'status_pernikahan')
            ->having('count', '>', 1)
            ->get()
            ->sum(function ($item) {
                return $item->count - 1;
            });

        // Contoh Data Sebelum dan Sesudah Transformasi (10 baris pertama)
        $sampleRaw = Dataset::take(10)->get();
        $sampleTransformed = $sampleRaw->map(function ($item) {
            return [
                'id' => $item->id,
                'usia_menikah' => $item->usia_menikah,
                'pendidikan_raw' => $item->pendidikan,
                'pendidikan_encoded' => Dataset::encodePendidikan($item->pendidikan),
                'pekerjaan_raw' => $item->pekerjaan,
                'pekerjaan_encoded' => Dataset::encodePekerjaan($item->pekerjaan),
                'pendapatan_raw' => $item->pendapatan,
                'pendapatan_encoded' => Dataset::encodePendapatan($item->pendapatan),
                'status_raw' => $item->status_pernikahan,
                'status_encoded' => Dataset::encodeLabel($item->status_pernikahan),
            ];
        });

        // Aturan Mapping Transformasi
        $encodingRules = [
            'pendidikan' => [
                'Tipe' => 'Ordinal Encoding (Tingkatan Pendidikan)',
                'Rules' => ['SD' => 1, 'SMP' => 2, 'SMA' => 3, 'D3' => 4, 'S1' => 5, 'S2/S3' => 6]
            ],
            'pekerjaan' => [
                'Tipe' => 'Binary Encoding',
                'Rules' => ['Tidak Bekerja' => 0, 'Bekerja' => 1]
            ],
            'pendapatan' => [
                'Tipe' => 'Ordinal Encoding (Tingkatan Ekonomi)',
                'Rules' => ['Rendah' => 1, 'Sedang' => 2, 'Tinggi' => 3]
            ],
            'status_pernikahan' => [
                'Tipe' => 'Target Label Encoding',
                'Rules' => ['Tidak Cerai' => 0, 'Cerai' => 1]
            ],
        ];

        return view('preprocessing.index', compact(
            'totalData',
            'missingValues',
            'totalMissing',
            'duplicatesCount',
            'sampleTransformed',
            'encodingRules'
        ));
    }

    // Aksi: Hapus Data Duplikat
    public function removeDuplicates()
    {
        // Ambil ID data unik pertama dari setiap grup data identik
        $uniqueIds = DB::table('datasets')
            ->select(DB::raw('MIN(id) as id'))
            ->groupBy('usia_menikah', 'pendidikan', 'pekerjaan', 'pendapatan', 'status_pernikahan')
            ->pluck('id')
            ->toArray();

        $beforeCount = Dataset::count();
        Dataset::whereNotIn('id', $uniqueIds)->delete();
        $afterCount = Dataset::count();
        $deletedCount = $beforeCount - $afterCount;

        return redirect()->route('preprocessing.index')
            ->with('success', "Penghapusan duplikat selesai. Sebanyak {$deletedCount} data duplikat berhasil dihapus!");
    }

    // Aksi: Bersihkan / Tangani Missing Value
    public function handleMissingValues(Request $request)
    {
        $action = $request->input('action', 'delete');

        if ($action === 'delete') {
            $deleted = Dataset::whereNull('usia_menikah')
                ->orWhere('usia_menikah', '<=', 0)
                ->orWhereNull('pendidikan')->orWhere('pendidikan', '')
                ->orWhereNull('pekerjaan')->orWhere('pekerjaan', '')
                ->orWhereNull('pendapatan')->orWhere('pendapatan', '')
                ->orWhereNull('status_pernikahan')->orWhere('status_pernikahan', '')
                ->delete();

            return redirect()->route('preprocessing.index')
                ->with('success', "Pembersihan selesai: {$deleted} baris dengan nilai kosong/tidak valid berhasil dihapus!");
        }

        return redirect()->route('preprocessing.index');
    }
}

