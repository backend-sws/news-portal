<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone', 25)->nullable()->after('email');
            $table->string('experience', 100)->nullable()->after('designation');
            $table->string('application_status', 30)->default('approved')->after('is_active')->index();
            $table->text('rejection_reason')->nullable()->after('application_status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['phone', 'experience', 'application_status', 'rejection_reason']);
        });
    }
};
