<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contensio_forms', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft');
            $table->text('success_message')->nullable();
            $table->string('redirect_url', 2000)->nullable();
            $table->boolean('send_notification_email')->default(false);
            $table->json('notification_emails')->nullable();
            $table->boolean('antispam_honeypot')->default(true);
            $table->unsignedInteger('submissions_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });

        Schema::create('contensio_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained('contensio_forms')->cascadeOnDelete();
            $table->string('type', 30);
            $table->string('label', 500);
            $table->string('description', 1000)->nullable();
            $table->string('placeholder', 500)->nullable();
            $table->string('name', 100);
            $table->boolean('is_required')->default(false);
            $table->enum('width', ['full', 'half'])->default('full');
            $table->json('options')->nullable();
            $table->json('validation')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['form_id', 'sort_order']);
        });

        Schema::create('contensio_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained('contensio_forms')->cascadeOnDelete();
            $table->json('data');
            $table->enum('status', ['new', 'read', 'starred', 'archived'])->default('new');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['form_id', 'status']);
            $table->index(['form_id', 'submitted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contensio_form_submissions');
        Schema::dropIfExists('contensio_form_fields');
        Schema::dropIfExists('contensio_forms');
    }
};
