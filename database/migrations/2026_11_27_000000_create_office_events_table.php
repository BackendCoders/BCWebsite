<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('office_events')) {
            Schema::create('office_events', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category')->default('Company Activities');
                $table->date('event_date')->nullable();
                $table->text('description')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_published')->default(true);
                $table->timestamps();

                $table->index(['is_published', 'category', 'order']);
            });
        }

        if (Schema::hasTable('office_images') && ! Schema::hasColumn('office_images', 'office_event_id')) {
            Schema::table('office_images', function (Blueprint $table) {
                $table->foreignId('office_event_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('office_events')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('office_images') && Schema::hasColumn('office_images', 'office_event_id')) {
            Schema::table('office_images', function (Blueprint $table) {
                $table->dropConstrainedForeignId('office_event_id');
            });
        }

        Schema::dropIfExists('office_events');
    }
};
