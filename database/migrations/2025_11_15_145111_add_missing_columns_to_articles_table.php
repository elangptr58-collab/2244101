<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }

            if (!Schema::hasColumn('articles', 'excerpt')) {
                $table->string('excerpt')->nullable()->after('slug');
            }

            if (!Schema::hasColumn('articles', 'featured_image')) {
                $table->string('featured_image')->nullable()->after('excerpt');
            }

            if (!Schema::hasColumn('articles', 'content')) {
                $table->longText('content')->nullable()->after('featured_image');
            }

            if (!Schema::hasColumn('articles', 'status')) {
                $table->string('status')->default('draft')->after('content');
            }

            if (!Schema::hasColumn('articles', 'published_at')) {
                $table->dateTime('published_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // SQLite tidak mendukung drop column, jadi kosongkan saja
        });
    }
};
