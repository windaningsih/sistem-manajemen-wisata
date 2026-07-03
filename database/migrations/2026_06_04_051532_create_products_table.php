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
   Schema::create('products', function (Blueprint $table) {

    $table->id();

    $table->string('nama_wisata');
    $table->string('kategori');
    $table->string('lokasi');
    $table->date('tanggal_kunjungan');
    $table->string('gambar')->nullable();
    $table->text('deskripsi')->nullable();

    $table->timestamps();
});
}
};
