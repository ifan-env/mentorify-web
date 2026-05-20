<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('conversation_id')
                ->after('id')
                ->constrained('conversations')
                ->cascadeOnDelete();

            $table->enum('message_type', ['text', 'image', 'file'])
                ->default('text')
                ->after('message');

            $table->string('attachment_url')->nullable()->after('message_type');

            // message bisa null jika hanya kirim attachment
            $table->text('message')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['conversation_id']);
            $table->dropColumn(['conversation_id', 'message_type', 'attachment_url']);
            $table->text('message')->nullable(false)->change();
        });
    }
};
