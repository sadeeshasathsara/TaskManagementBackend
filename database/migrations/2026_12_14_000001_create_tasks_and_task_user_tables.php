<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tasks')) {
            Schema::create('tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')
                    ->constrained('companies')
                    ->cascadeOnUpdate();
                $table->foreignId('branch_id')
                    ->nullable()
                    ->constrained('branches')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
                $table->foreignId('created_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->string('title');
                $table->decimal('rate', 12, 2)->default(0);
                $table->unsignedInteger('quantity')->default(1);
                $table->text('comment')->nullable();
                $table->enum('status', ['pending', 'in_progress', 'completed'])
                    ->default('pending');
                $table->enum('allocation_mode', ['solo', 'team'])
                    ->default('solo');

                $table->timestamps();
                $table->softDeletes();

                $table->index(['company_id', 'status']);
                $table->index(['company_id', 'allocation_mode']);
            });
        }

        if (! Schema::hasTable('task_user')) {
            Schema::create('task_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('task_id')
                    ->constrained('tasks')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->timestamps();

                $table->unique(['task_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('task_user');
        Schema::dropIfExists('tasks');
    }
};
