<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->decimal('score', 5, 2)->default(0);
            $table->unsignedSmallInteger('total_points')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->json('answers_json')->nullable();
            $table->timestamp('attempted_at')->useCurrent();
        });
    }

    public function down(): void { Schema::dropIfExists('quiz_attempts'); }
};
