<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            
            // Əsas məlumatlar
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content');
            $table->text('excerpt')->nullable();
            
            // SEO sahələri
            $table->text('meta_description')->nullable();
            $table->text('tags')->nullable();
            
            // Təşkil və kateqoriya
            $table->string('category')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            
            // Media
            $table->string('image_path')->nullable(); // featured_image yerinə image_path
            
            // Müəllif və tarixlər
            $table->unsignedBigInteger('author_id')->nullable();
            $table->timestamp('published_at')->nullable();
            
            // Statistika
            $table->integer('views')->default(0);
            $table->integer('likes')->default(0);
            $table->integer('comments_count')->default(0);
            
            // İndekslər və xarici açarlar
            $table->index(['status', 'published_at']);
            $table->index(['category']);
            $table->index(['author_id']);
            $table->index(['slug']);
            $table->index(['views']);
            $table->fullText(['title', 'content', 'tags']); // Full-text search üçün
            
            $table->timestamps();
            
            // Xarici açar əlaqələri
            $table->foreign('author_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('blogs');
    }
};