<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    protected $fillable = [
        'random_forest_model_id',
        'usia_menikah',
        'pendidikan',
        'pekerjaan',
        'pendapatan',
        'hasil_prediksi',
        'confidence',
        'voting_detail',
    ];

    protected $casts = [
        'voting_detail' => 'array',
        'confidence'    => 'decimal:2',
    ];

    public function model()
    {
        return $this->belongsTo(RandomForestModel::class, 'random_forest_model_id');
    }
}
