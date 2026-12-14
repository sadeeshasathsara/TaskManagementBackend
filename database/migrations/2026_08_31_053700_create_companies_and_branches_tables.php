<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 50)->unique();
                $table->string('email')->nullable();
                $table->string('phone', 50)->nullable();
                $table->text('address')->nullable();
                $table->boolean('is_active')->default(true)->comment('1 = Active, 0 = Inactive');
                $table->boolean('hrm_enabled')->default(false);
                $table->string('hrm_api_base_url', 500)->nullable();
                $table->timestamp('hrm_last_synced_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('branches')) {
            Schema::create('branches', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained('companies')->cascadeOnUpdate();
                $table->string('name');
                $table->string('branch_code', 50)->nullable();
                $table->string('phone', 50)->nullable();
                $table->text('address')->nullable();
                $table->boolean('is_main_branch')->default(false);
                $table->boolean('is_active')->default(true)->comment('1 = Active, 0 = Inactive');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
        Schema::dropIfExists('companies');
    }
};
