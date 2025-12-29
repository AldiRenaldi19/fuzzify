<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FuzzifySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Tambah Kriteria
        $c1 = \App\Models\Criteria::create(['name' => 'Harga', 'weight' => 0.4, 'type' => 'cost']);
        $c2 = \App\Models\Criteria::create(['name' => 'Kinerja', 'weight' => 0.4, 'type' => 'benefit']);
        $c3 = \App\Models\Criteria::create(['name' => 'Desain', 'weight' => 0.2, 'type' => 'benefit']);

        // 2. Tambah Alternatif
        $a1 = \App\Models\Alternative::create(['name' => 'MacBook Air M1']);
        $a2 = \App\Models\Alternative::create(['name' => 'ThinkPad X1']);

        // 3. Evaluasi MacBook Air M1 (Lengkap 3 Kriteria)
        \App\Models\Evaluation::create(['alternative_id' => $a1->id, 'criteria_id' => $c1->id, 'f1' => 0.7, 'f2' => 0.8, 'f3' => 0.9]);
        \App\Models\Evaluation::create(['alternative_id' => $a1->id, 'criteria_id' => $c2->id, 'f1' => 0.8, 'f2' => 0.9, 'f3' => 1.0]);
        \App\Models\Evaluation::create(['alternative_id' => $a1->id, 'criteria_id' => $c3->id, 'f1' => 0.9, 'f2' => 1.0, 'f3' => 1.0]);

        // 4. Evaluasi ThinkPad X1 (Lengkap 3 Kriteria)
        \App\Models\Evaluation::create(['alternative_id' => $a2->id, 'criteria_id' => $c1->id, 'f1' => 0.6, 'f2' => 0.7, 'f3' => 0.8]);
        \App\Models\Evaluation::create(['alternative_id' => $a2->id, 'criteria_id' => $c2->id, 'f1' => 0.7, 'f2' => 0.8, 'f3' => 0.9]);
        \App\Models\Evaluation::create(['alternative_id' => $a2->id, 'criteria_id' => $c3->id, 'f1' => 0.5, 'f2' => 0.6, 'f3' => 0.7]);
    }
}
