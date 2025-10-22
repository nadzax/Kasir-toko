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
        Schema::create('diskons', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['persen', 'nominal']); // jenis diskon
            $table->decimal('nilai', 12, 2); // nilai diskon
            $table->enum('tipe', ['minimal_belanja', 'produk']); // tipe diskon
            $table->decimal('minimal_belanja', 12, 2)->nullable(); // untuk diskon minimal belanja
            $table->unsignedBigInteger('produk_id')->nullable(); // untuk diskon produk
            $table->boolean('aktif')->default(true);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            
            $table->foreign('produk_id')->references('id')->on('produks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diskons');
    }
};
