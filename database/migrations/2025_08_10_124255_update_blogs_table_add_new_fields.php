<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('blogs', function (Blueprint $table) {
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

            if (Schema::hasColumn('blogs', 'featured_image') && !Schema::hasColumn('blogs', 'image_path')) {
                $table->renameColumn('featured_image', 'image_path');
            }

            // İndeks yaratmaq üçün sütunların olub-olmaması yoxlanır
            if (Schema::hasColumn('blogs', 'status') && Schema::hasColumn('blogs', 'published_at')) {
                $table->index(['status', 'published_at'], 'blogs_status_published_at_index');
            }
            if (Schema::hasColumn('blogs', 'category')) {
                $table->index('category', 'blogs_category_index');
            }
            if (Schema::hasColumn('blogs', 'author_id')) {
                $table->index('author_id', 'blogs_author_id_index');
            }
        });

        // Xarici açar constraint-in mövcudluğu yoxlanılır və yalnız yoxdursa əlavə edilir
        $foreignKeyExists = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_NAME = 'blogs' 
              AND CONSTRAINT_TYPE = 'FOREIGN KEY' 
              AND CONSTRAINT_NAME = 'blogs_author_id_foreign'
        ");

        if (empty($foreignKeyExists)) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->foreign('author_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    public function down()
    {
        // İndeks və xarici açarın mövcudluğu Doctrine Schema Manager ilə yoxlanır
        $sm = Schema::getConnection()->getDoctrineSchemaManager();
        $indexes = array_map(fn($idx) => $idx->getName(), $sm->listTableIndexes('blogs'));

        Schema::table('blogs', function (Blueprint $table) use ($indexes) {
            if (in_array('blogs_author_id_foreign', $indexes)) {
                $table->dropForeign('blogs_author_id_foreign');
            }

            if (in_array('blogs_author_id_index', $indexes)) {
                $table->dropIndex('blogs_author_id_index');
            }
            if (in_array('blogs_status_published_at_index', $indexes)) {
                $table->dropIndex('blogs_status_published_at_index');
            }
            if (in_array('blogs_category_index', $indexes)) {
                $table->dropIndex('blogs_category_index');
            }

            if (Schema::hasColumn('blogs', 'image_path') && !Schema::hasColumn('blogs', 'featured_image')) {
                $table->renameColumn('image_path', 'featured_image');
            }

            foreach (['meta_description', 'tags', 'category', 'author_id', 'published_at', 'likes', 'comments_count'] as $column) {
                if (Schema::hasColumn('blogs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
