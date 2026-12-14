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
            $table->string('title');
            $table->string('slug')->unique();
            $table->boolean('noindex')->default(false);
            $table->longText('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->unsignedTinyInteger('state')->default(1);
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedInteger('lft')->default(0);
            $table->unsignedInteger('rgt')->default(0);
            $table->integer('ordering')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['lft', 'rgt', 'parent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};
