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
        Schema::table('produks', function (Blueprint $table) {

            $table->string('kode_produk')->after('id');

            $table->integer('c1_penjualan')->default(0);
            $table->integer('c2_keuntungan')->default(0);
            $table->integer('c3_rating')->default(0);
            $table->integer('c4_frekuensi')->default(0);
            $table->integer('c5_biaya_produksi')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
