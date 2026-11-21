<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RandomForestModel extends Model
{
    protected $fillable = [
        'nama_model',
        'jumlah_pohon',
        'jumlah_fitur',
        'model_data',
        'akurasi_training',
        'akurasi_testing',
        'jumlah_data_training',
        'jumlah_data_testing',
        'is_active',
    ];

    protected $casts = [
        'model_data'       => 'array',
        'is_active'        => 'boolean',
        'akurasi_training' => 'decimal:2',
        'akurasi_testing'  => 'decimal:2',
    ];

    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }

    public static function getActive(): ?self
    {
        return static::where('is_active', true)->latest()->first();
    }
}
