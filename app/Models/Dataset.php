<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dataset extends Model
{
    use HasFactory;

    protected $fillable = [
        'usia_menikah',
        'pendidikan',
        'pekerjaan',
        'pendapatan',
        'status_pernikahan',
        'jenis_data',
        'sumber',
    ];

    // Scope untuk data training
    public function scopeTraining($query)
    {
        return $query->where('jenis_data', 'training');
    }

    // Scope untuk data testing
    public function scopeTesting($query)
    {
        return $query->where('jenis_data', 'testing');
    }

    // Encode fitur kategorikal ke numerik untuk RF
    public function getEncodedFeaturesAttribute(): array
    {
        return [
            'usia_menikah' => $this->usia_menikah,
            'pendidikan'   => self::encodePendidikan($this->pendidikan),
            'pekerjaan'    => self::encodePekerjaan($this->pekerjaan),
            'pendapatan'   => self::encodePendapatan($this->pendapatan),
        ];
    }

    public static function encodePendidikan(string $val): int
    {
        return match ($val) {
            'SD'    => 1,
            'SMP'   => 2,
            'SMA'   => 3,
            'D3'    => 4,
            'S1'    => 5,
            'S2/S3' => 6,
            default => 0,
        };
    }

    public static function encodePekerjaan(string $val): int
    {
        return match ($val) {
            'Bekerja' => 1,
            default   => 0,
        };
    }

    public static function encodePendapatan(string $val): int
    {
        return match ($val) {
            'Rendah' => 1,
            'Sedang' => 2,
            'Tinggi' => 3,
            default  => 0,
        };
    }

    public static function encodeLabel(string $val): int
    {
        return match ($val) {
            'Cerai' => 1,
            default => 0,
        };
    }

    public static function decodeLabel(int $val): string
    {
        return $val === 1 ? 'Cerai' : 'Tidak Cerai';
    }

    public static function decodePendidikan(int $val): string
    {
        return match ($val) {
            1 => 'SD', 2 => 'SMP', 3 => 'SMA',
            4 => 'D3', 5 => 'S1', 6 => 'S2/S3',
            default => '-',
        };
    }

    public static function decodePekerjaan(int $val): string
    {
        return $val === 1 ? 'Bekerja' : 'Tidak Bekerja';
    }

    public static function decodePendapatan(int $val): string
    {
        return match ($val) {
            1 => 'Rendah', 2 => 'Sedang', 3 => 'Tinggi', default => '-',
        };
    }
}
