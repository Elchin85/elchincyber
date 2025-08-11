<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('blogs', function (Blueprint $table) {
            // Hər sütunu ayrı-ayrılıqda yoxla və əlavə et
            if (!Schema::hasColumn('blogs', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('excerpt');
            }
            
            if (!Schema::hasColumn('blogs', 'tags')) {
                $table->text('tags')->nullable()->after('meta_description');
            }
            
            if (!Schema::hasColumn('blogs', 'category')) {
                $table->string('category')->nullable()->after('tags');
            }
            
            if (!Schema::hasColumn('blogs', 'author_id')) {
                $table->unsignedBigInteger('author_id')->nullable()->after('category');
            }
            
            if (!Schema::hasColumn('blogs', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('author_id');
            }
            
            if (!Schema::hasColumn('blogs', 'likes')) {
                $table->integer('likes')->default(0)->after('views');
            }
            
            if (!Schema::hasColumn('blogs', 'comments_count')) {
                $table->integer('comments_count')->default(0)->after('likes');
            }
        });
    }

    public function down()
    {
        Schema::table('blogs', function (Blueprint $table) {
            $columnsToRemove = [
                'meta_description', 'tags', 'category', 'author_id', 
                'published_at', 'likes', 'comments_count'
            ];
            
            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('blogs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};