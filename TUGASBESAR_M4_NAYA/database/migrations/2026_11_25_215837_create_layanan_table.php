<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('layanan')) {
        return;
    }
        Schema::create('layanan', function (Blueprint $table) {
            $table->string('id_layanan')->primary(); 
            $table->string('kategori');              
            $table->string('nama_layanan');          
            $table->integer('harga_reguler');        
            $table->integer('harga_express');       
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};