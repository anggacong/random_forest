<?php

namespace App\Services;

use App\Models\Dataset;
use App\Models\ImportLog;
use Illuminate\Http\UploadedFile;

class ExcelImportService
{
    private array $validPendidikan = ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2/S3'];
    private array $validPekerjaan  = ['Bekerja', 'Tidak Bekerja'];
    private array $validPendapatan = ['Rendah', 'Sedang', 'Tinggi'];
    private array $validStatus     = ['Cerai', 'Tidak Cerai'];

    /**
     * Import data dari file CSV atau XLSX ke tabel datasets.
     */
    public function import(UploadedFile $file, ?string $jenisData = null): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        $rows = match ($extension) {
            'csv'           => $this->parseCsv($file->getRealPath()),
            'xlsx', 'xls'   => $this->parseXlsx($file->getRealPath()),
            default         => throw new \Exception("Format file tidak didukung: {$extension}"),
        };

        $successRows = 0;
        $failedRows  = 0;
        $errors      = [];

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue; // Skip header
            }

            try {
                $data              = $this->validateAndMap($row, $index + 1);
                $data['jenis_data'] = $jenisData ?? 'raw';
                $data['sumber']    = 'import';
                Dataset::create($data);
                $successRows++;
            } catch (\Exception $e) {
                $failedRows++;
                $errors[] = "Baris " . ($index + 1) . ": " . $e->getMessage();
            }
        }

        ImportLog::create([
            'filename'      => $file->getClientOriginalName(),
            'jenis_data'    => $jenisData ?? 'all',
            'total_rows'    => max(0, count($rows) - 1),
            'success_rows'  => $successRows,
            'failed_rows'   => $failedRows,
            'errors'        => $errors,
        ]);

        return [
            'total'   => max(0, count($rows) - 1),
            'success' => $successRows,
            'failed'  => $failedRows,
            'errors'  => $errors,
        ];
    }

    // -------------------------------------------------------------------------
    // Parsers
    // -------------------------------------------------------------------------

    private function parseCsv(string $path): array
    {
        $rows = [];

        if (($handle = fopen($path, 'r')) !== false) {
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                $rows[] = $row;
            }
            fclose($handle);
        }

        return $rows;
    }

    private function parseXlsx(string $path): array
    {
        $zip = new \ZipArchive();

        if ($zip->open($path) !== true) {
            throw new \Exception('Tidak bisa membuka file Excel');
        }

        // Parse shared strings
        $sharedStrings = [];
        $ssXml         = $zip->getFromName('xl/sharedStrings.xml');

        if ($ssXml) {
            $ssDoc = simplexml_load_string($ssXml);
            foreach ($ssDoc->si as $si) {
                // Handle both <t> and <r><t> structures
                if (isset($si->t)) {
                    $sharedStrings[] = (string) $si->t;
                } else {
                    $parts = [];
                    foreach ($si->r as $r) {
                        $parts[] = (string) ($r->t ?? '');
                    }
                    $sharedStrings[] = implode('', $parts);
                }
            }
        }

        $wsXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if (!$wsXml) {
            throw new \Exception('Worksheet tidak ditemukan di file Excel');
        }

        $wsDoc = simplexml_load_string($wsXml);
        $rows  = [];

        foreach ($wsDoc->sheetData->row as $row) {
            $rowData = [];
            foreach ($row->c as $cell) {
                $t = (string) ($cell['t'] ?? '');
                $v = (string) ($cell->v ?? '');

                if ($t === 's') {
                    $rowData[] = $sharedStrings[(int) $v] ?? '';
                } else {
                    $rowData[] = $v;
                }
            }
            $rows[] = $rowData;
        }

        return $rows;
    }

    // -------------------------------------------------------------------------
    // Validation
    // -------------------------------------------------------------------------

    private function validateAndMap(array $row, int $rowNum): array
    {
        if (count($row) < 5) {
            throw new \Exception('Jumlah kolom tidak cukup (minimal 5 kolom)');
        }

        $usia      = (int) trim($row[0]);
        $pendidikan = trim($row[1]);
        $pekerjaan  = trim($row[2]);
        $pendapatan = trim($row[3]);
        $status     = trim($row[4]);

        if ($usia < 1 || $usia > 100) {
            throw new \Exception("Usia tidak valid: {$usia} (harus 1–100)");
        }

        if (!in_array($pendidikan, $this->validPendidikan, true)) {
            throw new \Exception(
                "Pendidikan tidak valid: '{$pendidikan}'. Harus salah satu dari: "
                . implode(', ', $this->validPendidikan)
            );
        }

        if (!in_array($pekerjaan, $this->validPekerjaan, true)) {
            throw new \Exception("Pekerjaan tidak valid: '{$pekerjaan}'. Harus: Bekerja atau Tidak Bekerja");
        }

        if (!in_array($pendapatan, $this->validPendapatan, true)) {
            throw new \Exception("Pendapatan tidak valid: '{$pendapatan}'. Harus: Rendah, Sedang, atau Tinggi");
        }

        if (!in_array($status, $this->validStatus, true)) {
            throw new \Exception("Status pernikahan tidak valid: '{$status}'. Harus: Cerai atau Tidak Cerai");
        }

        return [
            'usia_menikah'      => $usia,
            'pendidikan'        => $pendidikan,
            'pekerjaan'         => $pekerjaan,
            'pendapatan'        => $pendapatan,
            'status_pernikahan' => $status,
        ];
    }
}
