<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('revenue_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('professor_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('prof_amount', 10, 2);
            $table->decimal('admin_amount', 10, 2);
            $table->timestamp('calculated_at')->useCurrent();
        });
    }

    public function down(): void { Schema::dropIfExists('revenue_shares'); }
};
