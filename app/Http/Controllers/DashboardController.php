<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\RandomForestModel;
use App\Models\Prediction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_data'        => Dataset::count(),
            'training_data'     => Dataset::training()->count(),
            'testing_data'      => Dataset::testing()->count(),
            'total_models'      => RandomForestModel::count(),
            'total_predictions' => Prediction::count(),
            'active_model'      => RandomForestModel::getActive(),
        ];

        // Distribusi status pernikahan di data training
        $distribusiTraining = Dataset::training()
            ->selectRaw('status_pernikahan, count(*) as total')
            ->groupBy('status_pernikahan')
            ->pluck('total', 'status_pernikahan')
            ->toArray();

        // Model terbaru
        $latestModels = RandomForestModel::latest()->take(5)->get();

        // Prediksi terbaru
        $latestPredictions = Prediction::with('model')->latest()->take(5)->get();

        return view('dashboard', compact(
            'stats',
            'distribusiTraining',
            'latestModels',
            'latestPredictions'
        ));
    }
}
