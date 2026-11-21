<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dataset;

class DatasetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 20 Data Pelatihan (Training)
        $trainingData = [
            // Usia muda (<18), Pendidikan rendah, Tidak Bekerja / Rendah -> Kecenderungan Cerai
            ['usia_menikah' => 15, 'pendidikan' => 'SD', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 16, 'pendidikan' => 'SMP', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 16, 'pendidikan' => 'SD', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 17, 'pendidikan' => 'SMP', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 17, 'pendidikan' => 'SMA', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 18, 'pendidikan' => 'SMP', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 18, 'pendidikan' => 'SMA', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 15, 'pendidikan' => 'SMP', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],

            // Usia lebih matang (>=19), Pendidikan cukup, Bekerja, Pendapatan Sedang/Tinggi -> Kecenderungan Tidak Cerai
            ['usia_menikah' => 19, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 20, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 21, 'pendidikan' => 'D3', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 22, 'pendidikan' => 'S1', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Tinggi', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 23, 'pendidikan' => 'S1', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Tinggi', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 20, 'pendidikan' => 'D3', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Tinggi', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 19, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Tinggi', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 21, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],

            // Variasi tambahan
            ['usia_menikah' => 18, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 17, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 19, 'pendidikan' => 'SMP', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'training'],
            ['usia_menikah' => 24, 'pendidikan' => 'S1', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Tinggi', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'training'],
        ];

        // 8 Data Pengujian (Testing)
        $testingData = [
            ['usia_menikah' => 16, 'pendidikan' => 'SMP', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'testing'],
            ['usia_menikah' => 17, 'pendidikan' => 'SD', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'testing'],
            ['usia_menikah' => 18, 'pendidikan' => 'SMA', 'pekerjaan' => 'Tidak Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'testing'],
            ['usia_menikah' => 17, 'pendidikan' => 'SMP', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Rendah', 'status_pernikahan' => 'Cerai', 'jenis_data' => 'testing'],
            ['usia_menikah' => 20, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'testing'],
            ['usia_menikah' => 21, 'pendidikan' => 'D3', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Tinggi', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'testing'],
            ['usia_menikah' => 22, 'pendidikan' => 'S1', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'testing'],
            ['usia_menikah' => 19, 'pendidikan' => 'SMA', 'pekerjaan' => 'Bekerja', 'pendapatan' => 'Sedang', 'status_pernikahan' => 'Tidak Cerai', 'jenis_data' => 'testing'],
        ];

        foreach ($trainingData as $row) {
            $row['sumber'] = 'manual';
            Dataset::create($row);
        }

        foreach ($testingData as $row) {
            $row['sumber'] = 'manual';
            Dataset::create($row);
        }
    }
}

