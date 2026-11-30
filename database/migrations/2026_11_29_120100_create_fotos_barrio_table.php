<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fotos_barrio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barrio_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('imagen_path');
            $table->string('miniatura_path');
            $table->unsignedSmallInteger('ancho');
            $table->unsignedSmallInteger('alto');
            $table->string('descripcion', 500)->nullable();
            $table->string('lugar', 140)->nullable();
            $table->timestamp('tomada_at')->nullable()->index();
            $table->string('estado')->default('publicado')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fotos_barrio');
    }
};
