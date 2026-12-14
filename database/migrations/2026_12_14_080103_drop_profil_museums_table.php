<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('profil_museums');
    }

    public function down(): void
    {
        Schema::create('profil_museums', function (Blueprint $table) {
            $table->id();
            $table->string('nama_museum');
            $table->longText('sejarah')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->longText('visi')->nullable();
            $table->longText('misi')->nullable();
            $table->string('alamat')->nullable();
            $table->string('email')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }
};