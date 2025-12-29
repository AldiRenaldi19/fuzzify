<?php

namespace Database\Seeders;

use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Evaluation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FuzzifyCompleteSeeder extends Seeder
{
    public function run()
    {
        // 1. Matikan pengecekan foreign key agar bisa mengosongkan tabel
        Schema::disableForeignKeyConstraints();

        // Bersihkan Data Lama
        Evaluation::truncate();
        Alternative::truncate();
        Criteria::truncate();

        Schema::enableForeignKeyConstraints();

        // 2. Buat Kriteria (Bobot total harus 1.0)
        $c1 = Criteria::create(['name' => 'Harga', 'weight' => 0.4, 'type' => 'cost']);
        $c2 = Criteria::create(['name' => 'Kualitas RAM', 'weight' => 0.3, 'type' => 'benefit']);
        $c3 = Criteria::create(['name' => 'Desain', 'weight' => 0.3, 'type' => 'benefit']);

        // 3. Buat Alternatif & Evaluasi Otomatis (Auto-Fuzzy)
        $laptops = [
            ['name' => 'MacBook Air M2', 'vals' => [$c1->id => 17000000, $c2->id => 8, $c3->id => 9]],
            ['name' => 'ThinkPad X1 Nano', 'vals' => [$c1->id => 21000000, $c2->id => 16, $c3->id => 8]],
            ['name' => 'ASUS Zenbook S13', 'vals' => [$c1->id => 15000000, $c2->id => 16, $c3->id => 7]],
            ['name' => 'Axioo Pongo', 'vals' => [$c1->id => 10000000, $c2->id => 16, $c3->id => 5]],
        ];

        foreach ($laptops as $data) {
            $alt = Alternative::create(['name' => $data['name']]);
            foreach ($data['vals'] as $cId => $val) {
                Evaluation::create([
                    'alternative_id' => $alt->id,
                    'criteria_id' => $cId,
                    'f1' => $val * 0.95,
                    'f2' => $val,
                    'f3' => $val * 1.05,
                ]);
            }
        }
    }
}
