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
            if (!Schema::hasColumn('users', 'is_student')) {
                $table->boolean('is_student')->default(0);
            }
            if (!Schema::hasColumn('users', 'is_instructor')) {
                $table->boolean('is_instructor')->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_student')) {
                $table->dropColumn('is_student');
            }
            if (Schema::hasColumn('users', 'is_instructor')) {
                $table->dropColumn('is_instructor');
            }
        });
    }
};
