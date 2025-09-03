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
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->unsignedBigInteger('id_kategori')->constrained('kategoris');
            $table->text('deskripsi');
            $table->string('img');
            $table->string('fasilitas');
            $table->decimal('harga', 15, 2);
            $table->integer('sisa_kursi')->default(0);
            $table->date('tanggal_keberangkatan');
            $table->date('tanggal_kembali');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('id_kategori')->references('id')->on('kategoris')

            ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
