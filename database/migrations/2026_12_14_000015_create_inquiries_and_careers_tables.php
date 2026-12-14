<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 30)->default('contact')->index();
            $table->string('name', 120);
            $table->string('company_name', 150)->nullable();
            $table->string('email', 150);
            $table->string('phone', 30)->nullable();
            $table->string('subject', 200)->nullable();
            $table->string('ad_slot', 80)->nullable();
            $table->string('budget', 80)->nullable();
            $table->text('message');
            $table->string('status', 30)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('job_postings', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('department', 100)->default('Editorial');
            $table->string('location', 120)->default('पटना, बिहार');
            $table->string('employment_type', 60)->default('Full-time');
            $table->string('experience_required', 80)->nullable();
            $table->string('salary_range', 80)->nullable();
            $table->text('description');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('job_posting_id')->constrained('job_postings')->cascadeOnDelete();
            $table->string('applicant_name', 120);
            $table->string('email', 150);
            $table->string('phone', 30);
            $table->string('district', 80)->nullable();
            $table->string('experience', 100)->nullable();
            $table->string('resume_url', 500)->nullable();
            $table->text('cover_note')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_postings');
        Schema::dropIfExists('inquiries');
    }
};
