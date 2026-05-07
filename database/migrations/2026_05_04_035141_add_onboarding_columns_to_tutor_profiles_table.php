<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── STEP 1: Perbaiki data lama SEBELUM ubah skema ─────────────
        // Cari baris yang nilai experience atau education-nya bukan JSON valid,
        // lalu wrap jadi JSON array agar tidak crash setelah casting.
        DB::table('tutor_profiles')->get()->each(function ($row) {

            $updates = [];

            // Perbaiki kolom 'experience'
            if (!empty($row->experience)) {
                $decoded = json_decode($row->experience, true);
                // Jika decode gagal (null) artinya isinya string biasa, bukan JSON
                if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                    // Wrap string lama ke dalam array dengan key 'description'
                    $updates['experience'] = json_encode([
                        ['description' => $row->experience]
                    ]);
                }
            } else {
                // Jika null atau kosong, set sebagai empty array
                $updates['experience'] = json_encode([]);
            }

            // Perbaiki kolom 'education'
            if (!empty($row->education)) {
                $decoded = json_decode($row->education, true);
                if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                    $updates['education'] = json_encode([
                        ['institution' => $row->education]
                    ]);
                }
            } else {
                $updates['education'] = json_encode([]);
            }

            if (!empty($updates)) {
                DB::table('tutor_profiles')
                    ->where('id', $row->id)
                    ->update($updates);
            }
        });

        // ── STEP 2: Ubah skema & tambah kolom baru ────────────────────
        Schema::table('tutor_profiles', function (Blueprint $table) {

            // Ubah tipe education dari varchar(255) → text
            // agar bisa menampung JSON panjang
            $table->text('education')->nullable()->change();

            // Kolom-kolom baru untuk onboarding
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
            // Kembalikan education ke varchar(255)
            $table->string('education', 255)->nullable()->change();
        });
    }
};