<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        // Find the existing Admin account
        $admin = DB::table('users')
            ->where('email', 'admin@example.com')
            ->first();

        if (!$admin) {
            throw new \RuntimeException('Admin account not found.');
        }

        // Assign existing unowned courses to Admin
        DB::table('courses')
            ->whereNull('user_id')
            ->update(['user_id' => $admin->id]);

        // Remove the old foreign key
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // Make user_id mandatory
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });

        // Recreate the foreign key
        Schema::table('courses', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }
};