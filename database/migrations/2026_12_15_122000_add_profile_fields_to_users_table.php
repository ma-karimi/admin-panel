<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('cellphone', 20)->nullable()->unique()->after('email');
            $table->string('title')->nullable()->after('cellphone');
            $table->string('avatar')->nullable()->after('title');
            $table->boolean('status')->default(true)->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['cellphone']);
            $table->dropColumn(['cellphone', 'title', 'avatar', 'status']);
        });
    }
};
