<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\ImportLog;
use App\Services\ExcelImportService;
use Illuminate\Http\Request;

class DatasetController extends Controller
{
    public function __construct(private ExcelImportService $importService) {}

    public function index(Request $request)
    {
        $query = Dataset::query();

        if ($request->filled('jenis_data')) {
            $query->where('jenis_data', $request->jenis_data);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('pendidikan', 'like', "%{$request->search}%")
                  ->orWhere('pekerjaan', 'like', "%{$request->search}%")
                  ->orWhere('pendapatan', 'like', "%{$request->search}%")
                  ->orWhere('status_pernikahan', 'like', "%{$request->search}%");
            });
        }

        $datasets   = $query->latest()->paginate(15)->withQueryString();
        $importLogs = ImportLog::latest()->take(5)->get();

        $totalAll      = Dataset::count();
        $totalTraining = Dataset::training()->count();
        $totalTesting  = Dataset::testing()->count();
        $totalRaw      = Dataset::where('jenis_data', 'raw')->count();

        return view('dataset.index', compact('datasets', 'importLogs', 'totalAll', 'totalTraining', 'totalTesting', 'totalRaw'));
    }

    public function create()
    {
        return view('dataset.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'usia_menikah'      => 'required|integer|min:1|max:100',
            'pendidikan'        => 'required|in:SD,SMP,SMA,D3,S1,S2/S3',
            'pekerjaan'         => 'required|in:Bekerja,Tidak Bekerja',
            'pendapatan'        => 'required|in:Rendah,Sedang,Tinggi',
            'status_pernikahan' => 'required|in:Cerai,Tidak Cerai',
            'jenis_data'        => 'nullable|in:training,testing,raw',
        ]);

        $validated['jenis_data'] = $validated['jenis_data'] ?? 'raw';
        $validated['sumber']     = 'manual';
        Dataset::create($validated);

        return redirect()->route('dataset.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Dataset $dataset)
    {
        return view('dataset.edit', compact('dataset'));
    }

    public function update(Request $request, Dataset $dataset)
    {
        $validated = $request->validate([
            'usia_menikah'      => 'required|integer|min:1|max:100',
            'pendidikan'        => 'required|in:SD,SMP,SMA,D3,S1,S2/S3',
            'pekerjaan'         => 'required|in:Bekerja,Tidak Bekerja',
            'pendapatan'        => 'required|in:Rendah,Sedang,Tinggi',
            'status_pernikahan' => 'required|in:Cerai,Tidak Cerai',
            'jenis_data'        => 'required|in:training,testing',
        ]);

        $dataset->update($validated);

        return redirect()->route('dataset.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Dataset $dataset)
    {
        $dataset->delete();

        return redirect()->route('dataset.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    public function reset(Request $request)
    {
        $target = $request->input('target', 'all');

        if ($target === 'training') {
            Dataset::training()->delete();
            $message = 'Semua data pelatihan (training) berhasil dihapus!';
        } elseif ($target === 'testing') {
            Dataset::testing()->delete();
            $message = 'Semua data pengujian (testing) berhasil dihapus!';
        } elseif ($target === 'seed') {
            Dataset::truncate();
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'DatasetSeeder', '--force' => true]);
            $message = 'Dataset berhasil direset kembali ke data bawaan (20 Data Training & 8 Data Testing)!';
        } else {
            Dataset::truncate();
            $message = 'Seluruh dataset berhasil dikosongkan/dihapus total!';
        }

        return redirect()->route('dataset.index')->with('success', $message);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:5120',
        ]);

        try {
            $result  = $this->importService->import($request->file('file'), 'raw');
            $message = "Import berhasil! {$result['success']} data berhasil diimpor ke database.";

            if ($result['failed'] > 0) {
                $message .= " ({$result['failed']} data gagal)";
            }

            return redirect()->route('dataset.index')
                ->with('success', $message)
                ->with('import_errors', $result['errors']);
        } catch (\Exception $e) {
            return redirect()->route('dataset.index')
                ->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $filename = 'template_data_pernikahan.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $rows = [
            ['Usia Menikah', 'Pendidikan', 'Pekerjaan', 'Pendapatan', 'Status Pernikahan'],
            [17, 'SMP', 'Tidak Bekerja', 'Rendah', 'Cerai'],
            [20, 'SMA', 'Bekerja', 'Sedang', 'Tidak Cerai'],
            [15, 'SD', 'Tidak Bekerja', 'Rendah', 'Cerai'],
            [22, 'S1', 'Bekerja', 'Tinggi', 'Tidak Cerai'],
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
