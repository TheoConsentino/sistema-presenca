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
        Schema::create('turmas', function (Blueprint $table) {
            $table->id();
            // Assumindo que o professor (user) pode ser nulo ou excluído
            $table->foreignId('professor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nome'); // "3ºA - Matemática"
            $table->string('codigo_disciplina')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turmas');
    }
};
