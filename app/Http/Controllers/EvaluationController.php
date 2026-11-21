<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\RandomForestModel;
use App\Services\RandomForestService;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $models = RandomForestModel::latest()->get();
        $selectedModelId = $request->query('model_id');

        if ($selectedModelId) {
            $model = RandomForestModel::find($selectedModelId);
        } else {
            $model = RandomForestModel::getActive() ?? RandomForestModel::latest()->first();
        }

        $confusionMatrix = null;
        // Standar Evaluasi ML: Selalu menggunakan Data Pengujian (Testing Data)
        $testingDatasets = Dataset::testing()->get()->toArray();

        if ($model && !empty($testingDatasets)) {
            $rf = new RandomForestService($model->jumlah_pohon);
            $evalData = $rf->prepareTrainingData($testingDatasets);
            $confusionMatrix = $rf->confusionMatrix($model->model_data, $evalData);
        }

        $totalTraining = Dataset::training()->count();
        $totalTesting  = Dataset::testing()->count();

        return view('evaluation.index', compact(
            'models',
            'model',
            'confusionMatrix',
            'totalTraining',
            'totalTesting'
        ));
    }
}

