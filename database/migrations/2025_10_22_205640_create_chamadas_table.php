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
        Schema::create('chamadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('turma_id')->constrained('turmas')->onDelete('cascade');
            $table->string('token', 40)->unique();
            $table->enum('status', ['aberta', 'fechada'])->default('aberta');
            $table->text('observacoes')->nullable();
            $table->timestamp('expires_at'); // Hora que o token expira
            $table->timestamps(); // created_at será a hora de início
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chamadas');
    }
};
