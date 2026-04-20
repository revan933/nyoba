<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangTable extends Migration
{
    public function up()
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();

            // Data utama barang
            $table->string('nama_barang');
            $table->text('deskripsi')->nullable();

            // Harga & stok
            $table->integer('harga');
            $table->integer('stok')->default(0);

            // Gambar (optional)
            $table->string('gambar')->nullable();

            // Kategori (optional kalau mau relasi nanti)
            $table->string('kategori')->nullable();

            // Status barang
            $table->enum('status', ['tersedia', 'habis'])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('barang');
    }
}