<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('smart_scores')) {
            if (!Schema::hasColumns('smart_scores', [
                'id', 'calculation_id', 'alternative_id', 'score', 'rank_position',
            ])) {
                throw new RuntimeException('Tabel smart_scores sudah ada, tetapi kolomnya tidak sesuai. Tidak ada perubahan yang dilakukan.');
            }
            return;
        }

        Schema::create('smart_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_id')->constrained('calculations')->cascadeOnDelete();
            $table->foreignId('alternative_id')->constrained('alternatives')->cascadeOnDelete();
            $table->decimal('score', 15, 10);
            $table->unsignedTinyInteger('rank_position');
            $table->unique(['calculation_id', 'alternative_id'], 'smart_scores_calculation_alternative_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smart_scores');
    }
};
