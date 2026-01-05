<?php

use App\Enums\SourceType;
use App\Enums\TaskStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title', 255);
            $table->text('description')->nullable();

            $table->timestamp('deadline_at')->nullable()->index();

            $table->enum('status', array_map(fn($e) => $e->value, TaskStatus::cases()))
                ->default(TaskStatus::PENDING->value)
                ->index();

            $table->enum('source', array_map(fn($e) => $e->value, SourceType::cases()))
                ->default(SourceType::WEB->value)
                ->index();

            $table->unsignedBigInteger('created_from_message_id')->nullable()->index();

            $table->foreign('created_from_message_id', 'fk_tasks_created_from_message')
                ->references('id')
                ->on('messages')
                ->nullOnDelete();


            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'deadline_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
