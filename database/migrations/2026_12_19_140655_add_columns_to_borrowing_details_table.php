<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowing_details', function (Blueprint $table) {
            $table->foreignId('book_id')
                ->nullable()
                ->constrained('books')
                ->cascadeOnDelete();

            $table->integer('jumlah')->default(1);
            $table->integer('denda')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('borrowing_details', function (Blueprint $table) {
            $table->dropForeign(['book_id']);
            $table->dropColumn(['book_id', 'jumlah', 'denda']);
        });
    }
};