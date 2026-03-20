<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['subscription', 'course_purchase', 'live_booking']);
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->string('transaction_ref', 100)->nullable();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('subscription_id')->nullable()
                ->constrained('user_subscriptions')->nullOnDelete();
            $table->timestamp('date')->useCurrent();
        });
    }

    public function down(): void { Schema::dropIfExists('payments'); }
};
