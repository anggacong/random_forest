<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\PreprocessingController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\EvaluationController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Dataset Routes
Route::prefix('dataset')->name('dataset.')->group(function () {
    Route::get('/', [DatasetController::class, 'index'])->name('index');
    Route::get('/create', [DatasetController::class, 'create'])->name('create');
    Route::post('/', [DatasetController::class, 'store'])->name('store');
    Route::post('/reset', [DatasetController::class, 'reset'])->name('reset');
    Route::get('/{dataset}/edit', [DatasetController::class, 'edit'])->name('edit');
    Route::put('/{dataset}', [DatasetController::class, 'update'])->name('update');
    Route::delete('/{dataset}', [DatasetController::class, 'destroy'])->name('destroy');
    Route::post('/import', [DatasetController::class, 'import'])->name('import');
    Route::get('/download/template', [DatasetController::class, 'downloadTemplate'])->name('template');
});

// Preprocessing Data Routes
Route::prefix('preprocessing')->name('preprocessing.')->group(function () {
    Route::get('/', [PreprocessingController::class, 'index'])->name('index');
    Route::post('/remove-duplicates', [PreprocessingController::class, 'removeDuplicates'])->name('remove-duplicates');
    Route::post('/handle-missing', [PreprocessingController::class, 'handleMissingValues'])->name('handle-missing');
});

// Model Random Forest Routes
Route::prefix('model')->name('model.')->group(function () {
    Route::get('/', [ModelController::class, 'index'])->name('index');
    Route::post('/train', [ModelController::class, 'train'])->name('train');
    Route::get('/{model}', [ModelController::class, 'show'])->name('show');
    Route::post('/{model}/activate', [ModelController::class, 'activate'])->name('activate');
    Route::delete('/{model}', [ModelController::class, 'destroy'])->name('destroy');
});

// Evaluasi Model Route Khusus
Route::get('/evaluation', [EvaluationController::class, 'index'])->name('evaluation.index');

// Prediksi Routes
Route::prefix('prediction')->name('prediction.')->group(function () {
    Route::get('/', [PredictionController::class, 'index'])->name('index');
    Route::get('/create', [PredictionController::class, 'create'])->name('create');
    Route::post('/', [PredictionController::class, 'store'])->name('store');
    Route::post('/reset', [PredictionController::class, 'reset'])->name('reset');
    Route::get('/{prediction}', [PredictionController::class, 'show'])->name('show');
    Route::delete('/{prediction}', [PredictionController::class, 'destroy'])->name('destroy');
    Route::post('/batch', [PredictionController::class, 'batchPredict'])->name('batch');
});
