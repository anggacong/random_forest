<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Prediction;
use App\Models\RandomForestModel;
use App\Services\RandomForestService;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function index()
    {
        $predictions = Prediction::with('model')->latest()->paginate(15);
        $activeModel = RandomForestModel::getActive();

        return view('prediction.index', compact('predictions', 'activeModel'));
    }

    public function create()
    {
        $activeModel = RandomForestModel::getActive();

        return view('prediction.create', compact('activeModel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usia_menikah' => 'required|integer|min:1|max:100',
            'pendidikan'   => 'required|in:SD,SMP,SMA,D3,S1,S2/S3',
            'pekerjaan'    => 'required|in:Bekerja,Tidak Bekerja',
            'pendapatan'   => 'required|in:Rendah,Sedang,Tinggi',
        ]);

        $activeModel = RandomForestModel::getActive();

        if (!$activeModel) {
            return back()->with('error', 'Tidak ada model aktif. Silakan latih model terlebih dahulu!');
        }

        $rf = new RandomForestService($activeModel->jumlah_pohon);

        $features = [
            'usia_menikah' => (int) $request->usia_menikah,
            'pendidikan'   => Dataset::encodePendidikan($request->pendidikan),
            'pekerjaan'    => Dataset::encodePekerjaan($request->pekerjaan),
            'pendapatan'   => Dataset::encodePendapatan($request->pendapatan),
        ];

        $result = $rf->predict($activeModel->model_data, $features);

        $prediction = Prediction::create([
            'random_forest_model_id' => $activeModel->id,
            'usia_menikah'           => $request->usia_menikah,
            'pendidikan'             => $request->pendidikan,
            'pekerjaan'              => $request->pekerjaan,
            'pendapatan'             => $request->pendapatan,
            'hasil_prediksi'         => $result['label'],
            'confidence'             => $result['confidence'],
            'voting_detail'          => $result['tree_votes'],
        ]);

        return redirect()->route('prediction.show', $prediction)
            ->with('success', 'Klasifikasi berhasil!');
    }

    public function show(Prediction $prediction)
    {
        $prediction->load('model');

        return view('prediction.show', compact('prediction'));
    }

    public function destroy(Prediction $prediction)
    {
        $prediction->delete();

        return redirect()->route('prediction.index')
            ->with('success', 'Hasil klasifikasi berhasil dihapus!');
    }

    public function reset()
    {
        Prediction::truncate();

        return redirect()->route('prediction.index')
            ->with('success', 'Semua riwayat klasifikasi berhasil dibersihkan!');
    }

    /**
     * Klasifikasi batch untuk semua data testing.
     */
    public function batchPredict(Request $request)
    {
        $activeModel = RandomForestModel::getActive();

        if (!$activeModel) {
            return back()->with('error', 'Tidak ada model aktif!');
        }

        $testingData = Dataset::testing()->get();

        if ($testingData->isEmpty()) {
            return back()->with('error', 'Tidak ada data testing!');
        }

        $rf      = new RandomForestService($activeModel->jumlah_pohon);
        $results = [];

        foreach ($testingData as $data) {
            $features = [
                'usia_menikah' => (int) $data->usia_menikah,
                'pendidikan'   => Dataset::encodePendidikan($data->pendidikan),
                'pekerjaan'    => Dataset::encodePekerjaan($data->pekerjaan),
                'pendapatan'   => Dataset::encodePendapatan($data->pendapatan),
            ];

            $result = $rf->predict($activeModel->model_data, $features);

            Prediction::create([
                'random_forest_model_id' => $activeModel->id,
                'usia_menikah'           => $data->usia_menikah,
                'pendidikan'             => $data->pendidikan,
                'pekerjaan'              => $data->pekerjaan,
                'pendapatan'             => $data->pendapatan,
                'hasil_prediksi'         => $result['label'],
                'confidence'             => $result['confidence'],
                'voting_detail'          => $result['tree_votes'],
            ]);

            $results[] = $result;
        }

        return redirect()->route('prediction.index')
            ->with('success', count($results) . ' data testing berhasil diklasifikasi!');
    }
}
