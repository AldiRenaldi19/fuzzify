<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Kriteria
        Schema::create('criterias', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('weight', 8, 4);
            $table->enum('type', ['benefit', 'cost']);
            $table->timestamps();
        });

        // 2. Tabel Alternatif
        Schema::create('alternatives', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // 3. Tabel Penilaian (Fuzzy TFN)
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternative_id')->constrained()->onDelete('cascade');
            $table->foreignId('criteria_id')->constrained()->onDelete('cascade');
            $table->float('f1'); // Nilai bawah
            $table->float('f2'); // Nilai tengah
            $table->float('f3'); // Nilai atas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('alternatives');
        Schema::dropIfExists('criterias');
    }
};
