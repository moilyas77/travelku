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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_paket')->constrained('pakets');
            $table->string('nama_lengkap');
            $table->string('no_ktp')->unique();
            $table->string('no_hp');
            $table->string('email')->unique();
            $table->string('alamat');
            $table->integer('jumlah_orang');
            $table->enum('status_pembayaran', ['pending', 'lunas', 'batal'])->default('pending');
            $table->date('tanggal_pemesanan');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('id_paket')->references('id')->on('pakets');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
