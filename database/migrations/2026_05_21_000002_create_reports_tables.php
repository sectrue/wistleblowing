<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_categories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'slug']);
        });

        Schema::create('reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('report_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('public_code', 32)->unique();
            $table->string('access_secret_hash');
            $table->string('status', 40)->index();
            $table->string('reporter_type', 40)->default('anonymous');
            $table->timestamp('reported_at')->nullable();
            $table->timestamp('last_reporter_access_at')->nullable();
            $table->timestamp('last_manager_access_at')->nullable();
            $table->string('subject')->nullable();
            $table->longText('description');
            $table->json('reporter_sensitive_data')->nullable();
            $table->json('involved_sensitive_data')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'reported_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
        Schema::dropIfExists('report_categories');
    }
};
