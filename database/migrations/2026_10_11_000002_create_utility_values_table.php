<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('utility_values')) {
            if (!Schema::hasColumns('utility_values', [
                'id', 'calculation_id', 'alternative_id', 'criterion_id', 'utility',
            ])) {
                throw new RuntimeException('Tabel utility_values sudah ada, tetapi kolomnya tidak sesuai. Tidak ada perubahan yang dilakukan.');
            }

            $hasDuplicateRows = DB::table('utility_values')
                ->select('calculation_id', 'alternative_id', 'criterion_id')
                ->groupBy('calculation_id', 'alternative_id', 'criterion_id')
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if (!$hasDuplicateRows && !Schema::hasIndex(
                'utility_values',
                ['calculation_id', 'alternative_id', 'criterion_id'],
                'unique'
            )) {
                Schema::table('utility_values', function (Blueprint $table) {
                    $table->unique(
                        ['calculation_id', 'alternative_id', 'criterion_id'],
                        'utility_values_calculation_alternative_criterion_unique'
                    );
                });
            }

            return;
        }

        Schema::create('utility_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_id')->constrained('calculations')->cascadeOnDelete();
            $table->foreignId('alternative_id')->constrained('alternatives')->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
            $table->decimal('utility', 15, 8);
            $table->unique(['calculation_id', 'alternative_id', 'criterion_id'], 'utility_values_calculation_alternative_criterion_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utility_values');
    }
};
