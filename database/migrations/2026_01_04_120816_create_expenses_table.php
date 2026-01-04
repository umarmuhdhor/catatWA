<?php

use App\Enums\SourceType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedInteger('amount'); // rupiah, >0 di validation
            $table->string('category', 60)->index();

            // jangan default DB untuk "hari ini" (timezone), set di aplikasi saat create
            $table->date('spent_on')->index();

            $table->text('note')->nullable();

            $table->string('source')->default(SourceType::WEB->value)->index();

            $table->foreignId('created_from_message_id')
                ->nullable()
                ->constrained('messages')
                ->nullOnDelete()
                ->index();

            $table->timestamps();

            $table->index(['user_id', 'spent_on']);
            $table->index(['user_id', 'category']);
            $table->index(['user_id', 'spent_on', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
