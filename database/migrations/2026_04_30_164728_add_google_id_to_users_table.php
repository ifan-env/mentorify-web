<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Kolom google_id dan password nullable ditangani oleh migrasi
 * 2026_05_09_000001_add_google_id_and_nullable_password_to_users_table.
 * File ini dipertahankan agar urutan migrasi yang sudah pernah dijalankan tetap konsisten.
 */
return new class extends Migration
{
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
