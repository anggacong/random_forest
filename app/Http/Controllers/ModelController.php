<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\RandomForestModel;
use App\Services\RandomForestService;
use Illuminate\Http\Request;

class ModelController extends Controller
{
    public function index()
    {
        $models        = RandomForestModel::latest()->paginate(10);
        $totalData     = Dataset::count();
        $trainingCount = (int) round($totalData * 0.8);
        $testingCount  = $totalData - $trainingCount;

        return view('model.index', compact('models', 'totalData', 'trainingCount', 'testingCount'));
    }

    public function train(Request $request)
    {
        $request->validate([
            'nama_model'   => 'required|string|max:255',
            'jumlah_pohon' => 'required|integer|min:1|max:200',
        ]);

        $allDatasets = Dataset::all()->toArray();

        if (count($allDatasets) < 5) {
            return back()->with('error', 'Total dataset minimal 5 baris data untuk pelatihan dan pengujian!');
        }

        // Stratified Train-Test Split (80% : 20%) agar proporsi kelas 'Cerai' dan 'Tidak Cerai' seimbang
        $ceraiData      = array_values(array_filter($allDatasets, fn($r) => $r['status_pernikahan'] === 'Cerai'));
        $tidakCeraiData = array_values(array_filter($allDatasets, fn($r) => $r['status_pernikahan'] !== 'Cerai'));

        shuffle($ceraiData);
        shuffle($tidakCeraiData);

        $trainCeraiCount = (int) round(count($ceraiData) * 0.8);
        $trainTidakCeraiCount = (int) round(count($tidakCeraiData) * 0.8);

        $trainingDatasets = array_merge(
            array_slice($ceraiData, 0, $trainCeraiCount),
            array_slice($tidakCeraiData, 0, $trainTidakCeraiCount)
        );

        $testingDatasets = array_merge(
            array_slice($ceraiData, $trainCeraiCount),
            array_slice($tidakCeraiData, $trainTidakCeraiCount)
        );

        shuffle($trainingDatasets);
        shuffle($testingDatasets);

        // Update status jenis_data di database sesuai pembagian 80% : 20%
        $trainingIds = array_column($trainingDatasets, 'id');
        $testingIds  = array_column($testingDatasets, 'id');

        if (!empty($trainingIds)) {
            Dataset::whereIn('id', $trainingIds)->update(['jenis_data' => 'training']);
        }
        if (!empty($testingIds)) {
            Dataset::whereIn('id', $testingIds)->update(['jenis_data' => 'testing']);
        }

        $rf = new RandomForestService($request->jumlah_pohon);

        // Prepare data numerik
        $trainingData = $rf->prepareTrainingData($trainingDatasets);
        $testingData  = $rf->prepareTrainingData($testingDatasets);

        // Train forest dengan Bootstrap Sampling & Feature Selection m = √p
        $forestData = $rf->train($trainingData);

        // Calculate accuracy
        $akurasiTraining = $rf->calculateAccuracy($forestData, $trainingData);
        $akurasiTesting  = !empty($testingData)
            ? $rf->calculateAccuracy($forestData, $testingData)
            : null;

        // Nonaktifkan model lama
        RandomForestModel::where('is_active', true)->update(['is_active' => false]);

        // Simpan model baru ke database
        $model = RandomForestModel::create([
            'nama_model'           => $request->nama_model,
            'jumlah_pohon'         => $request->jumlah_pohon,
            'jumlah_fitur'         => (int) ceil(sqrt(4)), // m = √4 = 2
            'model_data'           => $forestData,
            'akurasi_training'     => round($akurasiTraining, 2),
            'akurasi_testing'      => $akurasiTesting !== null ? round($akurasiTesting, 2) : null,
            'jumlah_data_training' => count($trainingDatasets),
            'jumlah_data_testing'  => count($testingDatasets),
            'is_active'            => true,
        ]);

        $trainCount = count($trainingDatasets);
        $testCount  = count($testingDatasets);

        return redirect()->route('model.show', $model)
            ->with('success', "Model berhasil dilatih! Otomatis dipartisi: {$trainCount} Data Pelatihan (80%) dan {$testCount} Data Pengujian (20%).");
    }

    public function show(RandomForestModel $model)
    {
        $confusionMatrix  = null;
        $testingDatasets  = Dataset::testing()->get()->toArray();

        if (!empty($testingDatasets)) {
            $rf          = new RandomForestService($model->jumlah_pohon);
            $testingData = $rf->prepareTrainingData($testingDatasets);
            $confusionMatrix = $rf->confusionMatrix($model->model_data, $testingData);
        }

        return view('model.show', compact('model', 'confusionMatrix'));
    }

    public function activate(RandomForestModel $model)
    {
        RandomForestModel::where('is_active', true)->update(['is_active' => false]);
        $model->update(['is_active' => true]);

        return back()->with('success', "Model '{$model->nama_model}' berhasil diaktifkan!");
    }

    public function destroy(RandomForestModel $model)
    {
        $model->delete();

        return redirect()->route('model.index')
            ->with('success', 'Model berhasil dihapus!');
    }
}
