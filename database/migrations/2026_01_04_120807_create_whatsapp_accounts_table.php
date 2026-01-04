<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('whatsapp_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Bisa nomor biasa (628xx) atau @lid (string)
            $table->string('wa_identifier')->unique();

            // Opsional: kalau kamu ingin simpan nomor "manusia"
            $table->string('phone_number')->nullable()->index();

            // Device dari fonnte payload (kalau ada)
            $table->string('fonnte_device')->nullable()->index();

            $table->timestamp('verified_at')->nullable();
            $table->string('status')->default('CONNECTED')->index();
            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_accounts');
    }
};
