<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn('jenis');
            $table->foreignId('kategori_id')
                ->after('id')
                ->constrained('kategoris')
                ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->enum('jenis', ['pemasukan', 'pengeluaran']);
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }

};
