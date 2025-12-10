<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('questionnaire_id')->constrained('questionnaires')->onDelete('cascade'); // ⬅️ DITAMBAH
            $table->string('name');
            $table->string('type')->default('benefit'); // ⬅️ DITAMBAH (Tipe Kriteria: Benefit/Cost)
            $table->float('weight')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users'); // ⬅️ DIUBAH (Opsional, agar tahu siapa yang membuat kriteria)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
