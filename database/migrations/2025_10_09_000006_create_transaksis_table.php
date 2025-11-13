<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pembeli');
            $table->unsignedBigInteger('id_kasir');
            $table->date('tanggal_transaksi');
            $table->decimal('total_harga', 12, 2);
            $table->string('metode_pembayaran');
            $table->decimal('uang_diterima', 12, 2)->nullable();
            $table->decimal('uang_kembalian', 12, 2)->nullable();
            $table->timestamps();

            $table->foreign('id_pembeli')->references('id')->on('pembelis')->onDelete('cascade');
            $table->foreign('id_kasir')->references('id')->on('kasirs')->onDelete('cascade');
        });

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
