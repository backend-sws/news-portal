<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $table->text('rejection_reason')->nullable()->after('status');
            $table->timestamp('scheduled_at')->nullable()->after('published_at');
            $table->unsignedInteger('reactions_like')->default(0)->after('views_count');
            $table->unsignedInteger('reactions_love')->default(0)->after('reactions_like');
            $table->unsignedInteger('reactions_wow')->default(0)->after('reactions_love');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $table->dropColumn([
                'rejection_reason',
                'scheduled_at',
                'reactions_like',
                'reactions_love',
                'reactions_wow',
            ]);
        });
    }
};
