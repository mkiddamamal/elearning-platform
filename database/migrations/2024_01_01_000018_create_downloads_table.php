<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('secure_token', 191)->unique();
            $table->unsignedTinyInteger('max_downloads')->default(3);
            $table->timestamp('expires_at');
            $table->timestamp('downloaded_at')->nullable();
        });
    }

    public function down(): void { Schema::dropIfExists('downloads'); }
};
