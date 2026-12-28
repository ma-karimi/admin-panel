<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_category_id')->nullable()->constrained('blog_categories')->cascadeOnDelete();
            $table->text('title')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('slug')->nullable();
            $table->text('view_name')->nullable();
            $table->longText('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('image_alt')->nullable();
            $table->smallInteger('featured')->nullable();
            $table->bigInteger('likes_count')->nullable();
            $table->bigInteger('dislikes_count')->nullable();
            $table->bigInteger('views_count')->nullable();
            $table->bigInteger('comments_count')->nullable();
            $table->bigInteger('unique_likes_count')->nullable();
            $table->bigInteger('unique_dislikes_count')->nullable();
            $table->bigInteger('unique_views_count')->nullable();
            $table->bigInteger('ordering')->nullable();
            $table->text('sources')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->smallInteger('comment_status')->nullable();
            $table->smallInteger('status')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->string('source')->nullable();
            $table->string('source_name')->nullable();
        });

        Schema::create('blog_post_categories', function (Blueprint $table) {
            $table->foreignId('blog_category_id')->nullable()->constrained('blog_categories')->cascadeOnDelete();
            $table->foreignId('blog_post_id')->nullable()->constrained('blog_posts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_post_categories');
        Schema::dropIfExists('blog_posts');
    }
};
