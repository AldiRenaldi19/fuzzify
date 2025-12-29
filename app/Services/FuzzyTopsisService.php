<?php

namespace App\Services;

class FuzzyTopsisService
{
    public function calculate($alternatives, $criterias, $evaluations)
    {
        // 1. Mencari Nilai Maksimum f3 & Minimum f1 untuk Normalisasi
        $maxF3 = [];
        $minF1 = [];
        foreach ($criterias as $c) {
            $maxF3[$c->id] = $evaluations->where('criteria_id', $c->id)->max('f3') ?: 1;
            $minF1[$c->id] = $evaluations->where('criteria_id', $c->id)->min('f1') ?: 1;
        }

        // 2. Normalisasi & Matriks Terbobot
        $normalizedWeights = [];
        foreach ($alternatives as $a) {
            foreach ($criterias as $c) {
                $eval = $evaluations->where('alternative_id', $a->id)->where('criteria_id', $c->id)->first();

                // Penanganan Error: Jika data evaluasi kosong, beri nilai default 0
                $f1 = $eval ? $eval->f1 : 0;
                $f2 = $eval ? $eval->f2 : 0;
                $f3 = $eval ? $eval->f3 : 0;

                // Logika Normalisasi berdasarkan Tipe Kriteria (Benefit vs Cost)
                if ($c->type == 'cost') {
                    // Rumus Normalisasi Fuzzy untuk COST (Harga)
                    $n1 = $minF1[$c->id] / max($f3, 1);
                    $n2 = $minF1[$c->id] / max($f2, 1);
                    $n3 = $minF1[$c->id] / max($f1, 1);
                } else {
                    // Rumus Normalisasi Fuzzy untuk BENEFIT (Spek)
                    $n1 = $f1 / $maxF3[$c->id];
                    $n2 = $f2 / $maxF3[$c->id];
                    $n3 = $f3 / $maxF3[$c->id];
                }

                // Kalikan dengan bobot kriteria
                $normalizedWeights[$a->id][$c->id] = [
                    $n1 * $c->weight,
                    $n2 * $c->weight,
                    $n3 * $c->weight
                ];
            }
        }

        // 3. Hitung Kedekatan Relatif (Skor Akhir)
        $scores = [];
        foreach ($alternatives as $a) {
            $distancePos = 0;
            $distanceNeg = 0;

            foreach ($criterias as $c) {
                $v = $normalizedWeights[$a->id][$c->id];

                // Menggunakan Jarak Vertex ke Solusi Ideal Fuzzy
                // Ideal Positif (A*) dianggap (1,1,1) dan Negatif (A-) dianggap (0,0,0)
                $distancePos += sqrt((1 / 3) * (pow($v[0] - 1, 2) + pow($v[1] - 1, 2) + pow($v[2] - 1, 2)));
                $distanceNeg += sqrt((1 / 3) * (pow($v[0] - 0, 2) + pow($v[1] - 0, 2) + pow($v[2] - 0, 2)));
            }

            // Skor Akhir V: Jarak Negatif / (Jarak Positif + Jarak Negatif)
            $totalDistance = $distancePos + $distanceNeg;
            $scores[$a->id] = ($totalDistance > 0) ? ($distanceNeg / $totalDistance) : 0;
        }

        return $scores;
    }

    public function calculateDetailed($alternatives, $criterias, $evaluations)
    {
        $maxF3 = [];
        $minF1 = [];
        foreach ($criterias as $c) {
            $maxF3[$c->id] = $evaluations->where('criteria_id', $c->id)->max('f3') ?: 1;
            $minF1[$c->id] = $evaluations->where('criteria_id', $c->id)->min('f1') ?: 1;
        }

        $matrix = [];
        foreach ($alternatives as $a) {
            foreach ($criterias as $c) {
                $eval = $evaluations->where('alternative_id', $a->id)->where('criteria_id', $c->id)->first();
                $f1 = $eval->f1 ?? 0;
                $f2 = $eval->f2 ?? 0;
                $f3 = $eval->f3 ?? 0;

                if ($c->type == 'cost') {
                    $n = [$minF1[$c->id] / $f3, $minF1[$c->id] / $f2, $minF1[$c->id] / $f1];
                } else {
                    $n = [$f1 / $maxF3[$c->id], $f2 / $maxF3[$c->id], $f3 / $maxF3[$c->id]];
                }

                $matrix[$a->id][$c->id] = [
                    'normalized' => $n,
                    'weighted' => [$n[0] * $c->weight, $n[1] * $c->weight, $n[2] * $c->weight]
                ];
            }
        }

        $distances = [];
        $scores = [];
        foreach ($alternatives as $a) {
            $dPos = 0;
            $dNeg = 0;
            foreach ($criterias as $c) {
                $v = $matrix[$a->id][$c->id]['weighted'];
                $dPos += sqrt((1 / 3) * (pow($v[0] - 1, 2) + pow($v[1] - 1, 2) + pow($v[2] - 1, 2)));
                $dNeg += sqrt((1 / 3) * (pow($v[0] - 0, 2) + pow($v[1] - 0, 2) + pow($v[2] - 0, 2)));
            }
            $distances[$a->id] = ['pos' => $dPos, 'neg' => $dNeg];
            $scores[$a->id] = $dNeg / ($dPos + $dNeg);
        }

        return ['matrix' => $matrix, 'distances' => $distances, 'scores' => $scores];
    }
}
