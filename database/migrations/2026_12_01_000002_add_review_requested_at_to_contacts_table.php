<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('contacts') && ! Schema::hasColumn('contacts', 'review_requested_at')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->timestamp('review_requested_at')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('contacts') && Schema::hasColumn('contacts', 'review_requested_at')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->dropColumn('review_requested_at');
            });
        }
    }
};
