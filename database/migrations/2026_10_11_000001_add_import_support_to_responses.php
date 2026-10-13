<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('responses', function (Blueprint $table) {
            $table->char('import_fingerprint', 64)->nullable()->unique();
            $table->foreignId('import_batch_id')->nullable()->index();
        });
        Schema::create('criterion_importances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('response_id')->constrained('responses')->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
            $table->unsignedTinyInteger('value');
            $table->unique(['response_id', 'criterion_id']);
        });
        Schema::create('import_batches', function (Blueprint $table) {
            $table->id();
            $table->char('file_fingerprint', 64)->unique();
            $table->string('original_filename');
            $table->foreignId('imported_by')->constrained('users');
            $table->unsignedInteger('imported_rows')->default(0);
            $table->timestamps();
        });
        Schema::table('responses', function (Blueprint $table) {
            $table->foreign('import_batch_id')->references('id')->on('import_batches')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('responses', function (Blueprint $table) {
            $table->dropForeign(['import_batch_id']);
            $table->dropUnique(['import_fingerprint']);
            $table->dropColumn(['import_fingerprint', 'import_batch_id']);
        });
        Schema::dropIfExists('criterion_importances');
        Schema::dropIfExists('import_batches');
    }
};
