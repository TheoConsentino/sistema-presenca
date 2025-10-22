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
        Schema::create('presencas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chamada_id')->constrained('chamadas')->onDelete('cascade');
            $table->foreignId('aluno_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['presente', 'ausente'])->default('ausente');
            $table->timestamp('confirmado_em')->nullable(); // Hora que o aluno bipou
            $table->boolean('manual_override')->default(false); // Professor alterou
            $table->timestamps();
    
            $table->unique(['chamada_id', 'aluno_id']); // Garantia de unicidade
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presencas');
    }
};
