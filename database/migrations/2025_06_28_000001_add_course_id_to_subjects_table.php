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
        Schema::table('subjects', function (Blueprint $table) {
            // Remove course_id if it exists
            if (Schema::hasColumn('subjects', 'course_id')) {
                $table->dropForeign(['course_id']);
                $table->dropColumn('course_id');
            }
            // Add strand_id
            $table->unsignedBigInteger('strand_id')->after('instructor_id');
            $table->foreign('strand_id')->references('id')->on('strands')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['strand_id']);
            $table->dropColumn('strand_id');
            // Optionally re-add course_id if needed
        });
    }
}; 