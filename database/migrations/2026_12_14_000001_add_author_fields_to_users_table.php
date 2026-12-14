<?php

declare(strict_types=1);

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default(UserRole::Author->value)->after('email')->index();
            $table->string('designation')->nullable()->after('role');
            $table->string('district')->nullable()->after('designation')->index();
            $table->text('bio')->nullable()->after('district');
            $table->string('avatar')->nullable()->after('bio');
            $table->boolean('is_active')->default(true)->after('avatar')->index();
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'role',
                'designation',
                'district',
                'bio',
                'avatar',
                'is_active',
                'last_login_at',
            ]);
        });
    }
};
