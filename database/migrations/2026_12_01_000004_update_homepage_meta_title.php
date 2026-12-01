<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const NEW_TITLE = 'Backend Coders India | Websites, Software & Digital Marketing in Kanpur';
    private const PREVIOUS_TITLE = 'Digital Marketing & Web Development Company in Kanpur | Backend Coders India';

    public function up(): void
    {
        $exists = DB::table('pages')->where('slug', 'home')->exists();

        if ($exists) {
            DB::table('pages')
                ->where('slug', 'home')
                ->update([
                    'meta_title' => self::NEW_TITLE,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('pages')->insert([
                'title' => 'Home',
                'slug' => 'home',
                'meta_title' => self::NEW_TITLE,
                'is_index' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pages')
            ->where('slug', 'home')
            ->where('meta_title', self::NEW_TITLE)
            ->update([
                'meta_title' => self::PREVIOUS_TITLE,
                'updated_at' => now(),
            ]);
    }
};
