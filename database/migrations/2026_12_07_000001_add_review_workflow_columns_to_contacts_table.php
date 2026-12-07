<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('contacts')) {
            return;
        }

        Schema::table('contacts', function (Blueprint $table) {
            if (! Schema::hasColumn('contacts', 'project_name')) {
                $table->string('project_name')->nullable()->after('message');
            }
            if (! Schema::hasColumn('contacts', 'project_completed_at')) {
                $table->date('project_completed_at')->nullable()->after('project_name');
            }
            if (! Schema::hasColumn('contacts', 'review_status')) {
                $table->string('review_status', 40)->default('not_eligible')->index()->after('review_requested_at');
            }
            if (! Schema::hasColumn('contacts', 'review_last_contacted_at')) {
                $table->timestamp('review_last_contacted_at')->nullable()->after('review_status');
            }
            if (! Schema::hasColumn('contacts', 'review_follow_up_at')) {
                $table->date('review_follow_up_at')->nullable()->after('review_last_contacted_at');
            }
            if (! Schema::hasColumn('contacts', 'review_received_at')) {
                $table->timestamp('review_received_at')->nullable()->after('review_follow_up_at');
            }
            if (! Schema::hasColumn('contacts', 'review_opted_out')) {
                $table->boolean('review_opted_out')->default(false)->after('review_received_at');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('contacts')) {
            return;
        }

        $columns = array_values(array_filter([
            'project_name',
            'project_completed_at',
            'review_status',
            'review_last_contacted_at',
            'review_follow_up_at',
            'review_received_at',
            'review_opted_out',
        ], fn (string $col) => Schema::hasColumn('contacts', $col)));

        if (! empty($columns)) {
            Schema::table('contacts', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
