<?php
// database/migrations/xxxx_add_verification_fields_to_professors_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('professors', function (Blueprint $table) {
            $table->string('cv_path')->nullable()->after('speciality');           // CV (PDF)
            $table->string('diploma_path')->nullable()->after('cv_path');         // Diplôme (PDF/image)
            $table->string('certificate_path')->nullable()->after('diploma_path');// Certificat (PDF/image)
            $table->string('profile_photo')->nullable()->after('certificate_path');// Photo profil
            $table->string('linkedin_url')->nullable()->after('profile_photo');    // LinkedIn (optionnel)
            $table->text('rejection_reason')->nullable()->after('linkedin_url');   // Raison refus admin
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])
                  ->default('pending')->after('rejection_reason');                 // Statut vérification
        });
    }

    public function down(): void
    {
        Schema::table('professors', function (Blueprint $table) {
            $table->dropColumn([
                'cv_path', 'diploma_path', 'certificate_path',
                'profile_photo', 'linkedin_url', 'rejection_reason', 'verification_status'
            ]);
        });
    }
};