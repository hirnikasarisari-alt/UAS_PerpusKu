<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('member_id')
                ->nullable()
                ->after('id')
                ->constrained('members')
                ->cascadeOnDelete();

            $table->date('tanggal_pinjam')->nullable();
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->date('tanggal_kembali')->nullable();

            $table->integer('total_denda')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign(['member_id']);
            $table->dropColumn([
                'member_id',
                'tanggal_pinjam',
                'tanggal_jatuh_tempo',
                'tanggal_kembali',
                'total_denda',
            ]);
        });
    }
};