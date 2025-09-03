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
        Schema::create('jamaahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pesanan')->constrained('pesanans');
            $table->string('nama_lengkap');
            $table->string('no_ktp')->unique();
            $table->string('no_hp');
            $table->string('alamat')->nullable();
            $table->string('dokumen')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('id_pesanan')->references('id')->on('pesanans');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jamaahs');
    }
};
