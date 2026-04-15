<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title', 255);
            $table->enum('type', ['video', 'pdf', 'text']);
            $table->string('content_url', 255)->nullable();
            $table->unsignedSmallInteger('order_index')->default(0);
            $table->unsignedSmallInteger('duration_minutes')->default(0);
            $table->boolean('is_free_preview')->default(false);
            
            // Nouveaux champs ajoutés pour la logique de téléchargement
            $table->boolean('is_downloadable')->default(false);
            $table->decimal('download_price', 10, 2)->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('lessons'); }
};