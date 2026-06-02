<?php

use Illuminate\Database\Migrations\Migration;

// Kolom price_per_session sudah nullable sejak create_tutor_profiles_table.
// Migration ini dipertahankan agar urutan migrasi tidak berubah.
return new class extends Migration
{
    public function up(): void {}

    public function down(): void {}
};
