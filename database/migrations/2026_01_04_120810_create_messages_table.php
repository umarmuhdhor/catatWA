<?php

use App\Enums\MessageDirection;
use App\Enums\ParseIntent;
use App\Enums\ParseStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('whatsapp_account_id')
                ->nullable()
                ->constrained('whatsapp_accounts')
                ->nullOnDelete();

            $table->string('channel')->default('whatsapp')->index();
            $table->enum('direction', array_map(fn($e) => $e->value, MessageDirection::cases()))
                ->index();

            // sender dari payload (bisa nomor / @lid)
            $table->string('sender_identifier')->index();
            $table->string('sender_name')->nullable();

            // payload text utama
            $table->text('raw_text')->nullable();

            // kadang ada message id dari provider
            $table->string('provider_message_id')->nullable();
            $table->string('provider_inbox_id')->nullable();

            // Idempotency utama (wajib unique)
            $table->char('dedupe_hash', 64)->unique();

            $table->enum('parsed_intent', array_map(fn($e) => $e->value, ParseIntent::cases()))
                ->default(ParseIntent::UNKNOWN->value)
                ->index();

            $table->enum('parse_status', array_map(fn($e) => $e->value, ParseStatus::cases()))
                ->default(ParseStatus::RECEIVED->value)
                ->index();

            $table->text('parse_error')->nullable();

            // simpan raw payload JSON
            $table->json('meta_json');

            $table->timestamp('parsed_at')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            // UNIQUE nullable (MySQL boleh: multiple NULL allowed)
            $table->unique('provider_message_id');

            // query paling sering untuk inbox
            $table->index(['sender_identifier', 'created_at']);
            $table->index(['parse_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
