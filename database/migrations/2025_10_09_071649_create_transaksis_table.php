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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('id_pembeli');
            $table->string('id_kasir');
            $table->string('tanggal_transaksi');
            $table->decimal('total_harga');
            $table->string('metode_pembayaran');
            $table->decimal('uang_diterima', 12, 2)->nullable();
            $table->decimal('uang_kembalian', 12, 2)->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};
