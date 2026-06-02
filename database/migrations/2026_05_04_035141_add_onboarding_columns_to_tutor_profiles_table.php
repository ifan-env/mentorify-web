<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom-kolom baru untuk onboarding
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->string('display_name', 100)->nullable()->after('user_id');
            $table->string('title', 150)->nullable()->after('display_name');
            $table->string('avatar', 255)->nullable()->after('title');
            $table->json('languages')->nullable()->after('bio');
            $table->json('skills')->nullable()->after('languages');
            $table->json('certifications')->nullable()->after('skills');
            $table->json('portfolio_links')->nullable()->after('certifications');
        });
    }

    public function down(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'display_name',
                'title',
                'avatar',
                'languages',
                'skills',
                'certifications',
                'portfolio_links',
            ]);
        });
    }
};
