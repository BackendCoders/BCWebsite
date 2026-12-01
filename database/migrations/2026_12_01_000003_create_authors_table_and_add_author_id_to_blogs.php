<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('authors')) {
            Schema::create('authors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('designation')->nullable();
                $table->string('photo')->nullable();
                $table->text('bio')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('twitter_url')->nullable();
                $table->string('website_url')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('blogs') && ! Schema::hasColumn('blogs', 'author_id')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->foreignId('author_id')
                    ->nullable()
                    ->after('category_id')
                    ->constrained('authors')
                    ->nullOnDelete();
            });
        }

        // Seed the verified existing author (Ravindra Verma) from owner/blog-detail profile
        $existingAuthor = DB::table('authors')->where('slug', 'ravindra-verma')->first();
        if (! $existingAuthor) {
            $authorId = DB::table('authors')->insertGetId([
                'name' => 'Ravindra Verma',
                'slug' => 'ravindra-verma',
                'designation' => 'Founder and Chief Executive Officer',
                'photo' => 'assets/images/ceo.webp',
                'bio' => 'Ravindra Verma is the Founder & CEO of Backend Coders India with over 10 years of hands-on experience in full-stack architecture, Laravel engineering, and technical SEO systems.',
                'linkedin_url' => 'https://www.linkedin.com/in/ravindra-verma-55801a210/',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $authorId = $existingAuthor->id;
        }

        // Assign only posts already verified as authored by Ravindra Verma; leave other posts null for admin confirmation
        if (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'author_id')) {
            $verifiedSlugs = [
                'how-to-choose-a-website-development-company',
                'how-to-choose-a-website-development-company-in-kanpur',
                'custom-web-application-development-company-in-india-build-smarter-software-for-business-growth',
            ];

            DB::table('blogs')
                ->whereIn('slug', $verifiedSlugs)
                ->whereNull('author_id')
                ->update(['author_id' => $authorId]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'author_id')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropConstrainedForeignId('author_id');
            });
        }

        Schema::dropIfExists('authors');
    }
};
