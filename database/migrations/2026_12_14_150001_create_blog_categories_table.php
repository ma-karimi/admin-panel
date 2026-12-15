<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->text('title')->nullable();
            $table->text('rss_title')->nullable();
            $table->text('slug')->nullable();
            $table->boolean('noindex')->default(false);
            $table->text('view_name')->nullable();
            $table->text('post_view_name')->nullable();
            $table->text('page_view_name')->nullable();
            $table->text('business_page_view_name')->nullable();
            $table->longText('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->text('featured_image')->nullable();
            $table->text('featured_image_path')->nullable();
            $table->text('featured_video')->nullable();
            $table->text('featured_video_path')->nullable();
            $table->smallInteger('has_rss')->nullable();
            $table->smallInteger('featured')->nullable();
            $table->bigInteger('views_count')->nullable();
            $table->bigInteger('unique_views_count')->nullable();
            $table->bigInteger('parent_id')->nullable();
            $table->bigInteger('lft')->nullable();
            $table->bigInteger('rgt')->nullable();
            $table->bigInteger('ordering')->nullable();
            $table->unsignedTinyInteger('state')->default(1);
            $table->bigInteger('created_by')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->bigInteger('deleted_by')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->index(['lft', 'rgt', 'parent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};
