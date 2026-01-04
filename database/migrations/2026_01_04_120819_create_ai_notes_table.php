<?php

use App\Enums\SourceType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ai_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('kind', 40)->index(); // daily_summary, weekly_summary, draft
            $table->text('content');

            $table->string('source')->default(SourceType::WEB->value)->index();

            $table->foreignId('created_from_message_id')
                ->nullable()
                ->constrained('messages')
                ->nullOnDelete()
                ->index();

            $table->json('meta_json')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'kind', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_notes');
    }
};
