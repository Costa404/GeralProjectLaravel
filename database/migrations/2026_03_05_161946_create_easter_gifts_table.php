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
    Schema::create('easter_gifts', function (Blueprint $table) {
        $table->id();
        $table->string('nome_da_prenda');
        $table->decimal('valor_previsto', 8, 2);
        $table->decimal('valor_gasto', 8, 2)->nullable();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('easter_gifts');
    }
};
