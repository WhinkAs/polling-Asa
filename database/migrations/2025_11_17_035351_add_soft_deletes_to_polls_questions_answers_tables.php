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
        // Tambahkan deleted_at ke tabel polls
        Schema::table('polls', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Tambahkan deleted_at ke tabel questions
        Schema::table('questions', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Tambahkan deleted_at ke tabel answers
        Schema::table('answers', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus deleted_at dari answers
        Schema::table('answers', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Hapus deleted_at dari questions
        Schema::table('questions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Hapus deleted_at dari polls
        Schema::table('polls', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};