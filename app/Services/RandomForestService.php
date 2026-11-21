<?php

namespace App\Services;

use App\Models\Dataset;

class RandomForestService
{
    private int $nTrees;
    private int $mFeatures;        // m = ceil(sqrt(p))
    private array $featureNames = ['usia_menikah', 'pendidikan', 'pekerjaan', 'pendapatan'];
    private int $totalFeatures = 4; // p = 4 fitur

    public function __construct(int $nTrees = 10)
    {
        $this->nTrees    = $nTrees;
        $this->mFeatures = (int) ceil(sqrt($this->totalFeatures)); // m = √4 = 2
    }

    // -------------------------------------------------------------------------
    // Training
    // -------------------------------------------------------------------------

    /**
     * Latih Random Forest dari data training.
     *
     * @param  array $trainingData  Array of ['usia_menikah'=>int, 'pendidikan'=>int, 'pekerjaan'=>int, 'pendapatan'=>int, 'label'=>int]
     * @return array  Forest structure
     */
    public function train(array $trainingData): array
    {
        $forest = [];

        for ($i = 0; $i < $this->nTrees; $i++) {
            // Bootstrap sampling: ambil N sampel dengan replacement
            $bootstrapSample = $this->bootstrapSampling($trainingData);

            // Pilih m fitur secara acak
            $selectedFeatures = $this->selectFeatures();

            // Bangun decision tree
            $tree = $this->buildTree($bootstrapSample, $selectedFeatures, 0);

            $forest[] = [
                'tree'     => $tree,
                'features' => $selectedFeatures,
            ];
        }

        return [
            'forest'        => $forest,
            'n_trees'       => $this->nTrees,
            'm_features'    => $this->mFeatures,
            'feature_names' => $this->featureNames,
        ];
    }

    // -------------------------------------------------------------------------
    // Bootstrap Sampling
    // -------------------------------------------------------------------------

    /**
     * Bootstrap Sampling: ambil N sampel dengan replacement.
     * Menggunakan Balanced Stratified Bootstrap Sampling jika data tidak seimbang
     * agar kelas minoritas (Cerai) terwakili dengan adil di setiap pohon keputusan.
     */
    private function bootstrapSampling(array $data): array
    {
        $n = count($data);
        if ($n === 0) return [];

        $cerai      = array_values(array_filter($data, fn($d) => $d['label'] === 1));
        $tidakCerai = array_values(array_filter($data, fn($d) => $d['label'] === 0));

        // Jika salah satu kelas kosong atau seimbang, gunakan standard random sampling
        if (empty($cerai) || empty($tidakCerai)) {
            $sample = [];
            for ($i = 0; $i < $n; $i++) {
                $sample[] = $data[array_rand($data)];
            }
            return $sample;
        }

        // Jika ada ketimpangan kelas, jaga representasi seimbang pada bootstrap sample
        $half = (int) ceil($n / 2);
        $sample = [];

        for ($i = 0; $i < $half; $i++) {
            $sample[] = $cerai[array_rand($cerai)];
        }
        for ($i = 0; $i < ($n - $half); $i++) {
            $sample[] = $tidakCerai[array_rand($tidakCerai)];
        }

        shuffle($sample);
        return $sample;
    }

    // -------------------------------------------------------------------------
    // Feature Selection
    // -------------------------------------------------------------------------

    /**
     * Feature Selection: pilih m fitur secara acak (m = √p).
     */
    private function selectFeatures(): array
    {
        $indices = range(0, $this->totalFeatures - 1);
        shuffle($indices);
        $selected = array_slice($indices, 0, $this->mFeatures);

        return array_map(fn ($i) => $this->featureNames[$i], $selected);
    }

    // -------------------------------------------------------------------------
    // Decision Tree (GINI)
    // -------------------------------------------------------------------------

    /**
     * Build Decision Tree secara rekursif menggunakan GINI Index.
     */
    private function buildTree(array $data, array $features, int $depth): array
    {
        $labels       = array_column($data, 'label');
        $uniqueLabels = array_unique($labels);

        // Stopping conditions
        if (count($uniqueLabels) === 1) {
            return ['type' => 'leaf', 'class' => $uniqueLabels[0], 'count' => count($data)];
        }

        if (count($data) <= 2 || $depth >= 10) {
            return ['type' => 'leaf', 'class' => $this->majorityClass($labels), 'count' => count($data)];
        }

        // Cari split terbaik dari fitur yang dipilih
        $bestSplit = $this->findBestSplit($data, $features);

        if ($bestSplit === null) {
            return ['type' => 'leaf', 'class' => $this->majorityClass($labels), 'count' => count($data)];
        }

        // Pilih m fitur baru untuk cabang berikutnya
        $newFeatures = $this->selectFeatures();

        return [
            'type'      => 'node',
            'feature'   => $bestSplit['feature'],
            'threshold' => $bestSplit['threshold'],
            'gini'      => $bestSplit['gini'],
            'left'      => $this->buildTree($bestSplit['left_data'], $newFeatures, $depth + 1),
            'right'     => $this->buildTree($bestSplit['right_data'], $newFeatures, $depth + 1),
        ];
    }

    /**
     * Cari split terbaik menggunakan Gini Index.
     */
    private function findBestSplit(array $data, array $features): ?array
    {
        $bestGini  = PHP_FLOAT_MAX;
        $bestSplit = null;

        foreach ($features as $feature) {
            $values = array_unique(array_column($data, $feature));
            sort($values);

            for ($i = 0; $i < count($values) - 1; $i++) {
                $threshold = ($values[$i] + $values[$i + 1]) / 2;

                $leftData  = array_values(array_filter($data, fn ($row) => $row[$feature] <= $threshold));
                $rightData = array_values(array_filter($data, fn ($row) => $row[$feature] > $threshold));

                if (empty($leftData) || empty($rightData)) {
                    continue;
                }

                $gini = $this->weightedGini($leftData, $rightData, count($data));

                if ($gini < $bestGini) {
                    $bestGini  = $gini;
                    $bestSplit = [
                        'feature'    => $feature,
                        'threshold'  => $threshold,
                        'gini'       => $gini,
                        'left_data'  => $leftData,
                        'right_data' => $rightData,
                    ];
                }
            }
        }

        return $bestSplit;
    }

    /**
     * Hitung Weighted Gini Index.
     */
    private function weightedGini(array $left, array $right, int $total): float
    {
        $giniLeft  = $this->giniImpurity(array_column($left, 'label'));
        $giniRight = $this->giniImpurity(array_column($right, 'label'));

        return (count($left) / $total) * $giniLeft
             + (count($right) / $total) * $giniRight;
    }

    /**
     * Hitung Gini Impurity untuk satu node.
     * Gini = 1 - Σ(pi²)
     */
    private function giniImpurity(array $labels): float
    {
        $n = count($labels);
        if ($n === 0) {
            return 0.0;
        }

        $counts = array_count_values($labels);
        $gini   = 1.0;

        foreach ($counts as $count) {
            $p     = $count / $n;
            $gini -= $p * $p;
        }

        return $gini;
    }

    /**
     * Ambil kelas mayoritas.
     */
    private function majorityClass(array $labels): int
    {
        $counts = array_count_values($labels);
        arsort($counts);

        return (int) array_key_first($counts);
    }

    // -------------------------------------------------------------------------
    // Prediction
    // -------------------------------------------------------------------------

    /**
     * Prediksi satu sampel menggunakan forest (voting mayoritas).
     *
     * @param  array $forestData  Struktur forest dari train()
     * @param  array $features    ['usia_menikah'=>int, 'pendidikan'=>int, 'pekerjaan'=>int, 'pendapatan'=>int]
     * @return array
     */
    public function predict(array $forestData, array $features): array
    {
        $votes      = [];
        $treeVotes  = [];

        foreach ($forestData['forest'] as $i => $treeData) {
            $prediction             = $this->traverseTree($treeData['tree'], $features);
            $votes[]                = $prediction;
            $treeVotes['tree_' . ($i + 1)] = $prediction === 1 ? 'Cerai' : 'Tidak Cerai';
        }

        $voteCount      = array_count_values($votes);
        $totalVotes     = count($votes);
        $predictedClass = $this->majorityClass($votes);
        $confidence     = ($voteCount[$predictedClass] / $totalVotes) * 100;

        return [
            'class'       => $predictedClass,
            'label'       => Dataset::decodeLabel($predictedClass),
            'confidence'  => round($confidence, 2),
            'votes'       => $voteCount,
            'tree_votes'  => $treeVotes,
            'total_trees' => $totalVotes,
        ];
    }

    /**
     * Traversal decision tree untuk prediksi.
     */
    private function traverseTree(array $node, array $features): int
    {
        if ($node['type'] === 'leaf') {
            return (int) $node['class'];
        }

        $featureVal = $features[$node['feature']] ?? 0;

        if ($featureVal <= $node['threshold']) {
            return $this->traverseTree($node['left'], $features);
        }

        return $this->traverseTree($node['right'], $features);
    }

    // -------------------------------------------------------------------------
    // Data Preparation
    // -------------------------------------------------------------------------

    /**
     * Encode data dari Database untuk training/testing.
     *
     * @param  array $datasets  Array of Dataset->toArray()
     * @return array
     */
    public function prepareTrainingData(array $datasets): array
    {
        return array_map(function ($dataset) {
            return [
                'usia_menikah' => (int) $dataset['usia_menikah'],
                'pendidikan'   => Dataset::encodePendidikan($dataset['pendidikan']),
                'pekerjaan'    => Dataset::encodePekerjaan($dataset['pekerjaan']),
                'pendapatan'   => Dataset::encodePendapatan($dataset['pendapatan']),
                'label'        => Dataset::encodeLabel($dataset['status_pernikahan']),
                'raw_pendidikan' => $dataset['pendidikan'],
                'raw_pekerjaan'  => $dataset['pekerjaan'],
                'raw_pendapatan' => $dataset['pendapatan'],
            ];
        }, $datasets);
    }

    // -------------------------------------------------------------------------
    // Evaluation
    // -------------------------------------------------------------------------

    /**
     * Hitung akurasi model.
     */
    public function calculateAccuracy(array $forestData, array $testData): float
    {
        if (empty($testData)) {
            return 0.0;
        }

        $correct = 0;

        foreach ($testData as $item) {
            $features = [
                'usia_menikah' => $item['usia_menikah'],
                'pendidikan'   => $item['pendidikan'],
                'pekerjaan'    => $item['pekerjaan'],
                'pendapatan'   => $item['pendapatan'],
            ];
            $result = $this->predict($forestData, $features);

            if ($result['class'] === (int) $item['label']) {
                $correct++;
            }
        }

        return ($correct / count($testData)) * 100;
    }

    /**
     * Confusion Matrix.
     */
    public function confusionMatrix(array $forestData, array $testData): array
    {
        $matrix  = ['TP' => 0, 'FP' => 0, 'TN' => 0, 'FN' => 0];
        $details = [];

        foreach ($testData as $item) {
            $features = [
                'usia_menikah' => $item['usia_menikah'],
                'pendidikan'   => $item['pendidikan'],
                'pekerjaan'    => $item['pekerjaan'],
                'pendapatan'   => $item['pendapatan'],
            ];
            $result    = $this->predict($forestData, $features);
            $predicted = $result['class'];
            $actual    = (int) $item['label'];

            $details[] = [
                'actual'       => Dataset::decodeLabel($actual),
                'predicted'    => Dataset::decodeLabel($predicted),
                'correct'      => $predicted === $actual,
                'confidence'   => $result['confidence'],
                'usia_menikah' => $item['usia_menikah'],
                'pendidikan'   => $item['raw_pendidikan'] ?? Dataset::decodePendidikan($item['pendidikan']),
                'pekerjaan'    => $item['raw_pekerjaan'] ?? Dataset::decodePekerjaan($item['pekerjaan']),
                'pendapatan'   => $item['raw_pendapatan'] ?? Dataset::decodePendapatan($item['pendapatan']),
            ];

            if ($actual === 1 && $predicted === 1) {
                $matrix['TP']++;
            } elseif ($actual === 0 && $predicted === 1) {
                $matrix['FP']++;
            } elseif ($actual === 0 && $predicted === 0) {
                $matrix['TN']++;
            } else {
                $matrix['FN']++;
            }
        }

        $precision = ($matrix['TP'] + $matrix['FP']) > 0
            ? $matrix['TP'] / ($matrix['TP'] + $matrix['FP']) * 100
            : 0;

        $recall = ($matrix['TP'] + $matrix['FN']) > 0
            ? $matrix['TP'] / ($matrix['TP'] + $matrix['FN']) * 100
            : 0;

        $f1 = ($precision + $recall) > 0
            ? 2 * ($precision * $recall) / ($precision + $recall)
            : 0;

        $total     = count($testData);
        $correct   = $matrix['TP'] + $matrix['TN'];
        $accuracy  = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

        return [
            'matrix'    => $matrix,
            'accuracy'  => $accuracy,
            'precision' => round($precision, 2),
            'recall'    => round($recall, 2),
            'f1_score'  => round($f1, 2),
            'details'   => $details,
            'total'     => $total,
            'correct'   => $correct,
        ];
    }
}
