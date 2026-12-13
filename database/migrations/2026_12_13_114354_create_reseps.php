<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reseps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('nama');
            $table->integer('porsi')->default(1);
            $table->integer('waktu_masak')->default(15);
            $table->text('deskripsi')->nullable();
            $table->text('langkah');
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('makanan_resep', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resep_id')->constrained('reseps')->onDelete('cascade');
            $table->foreignId('makanan_id')->constrained('makanans')->onDelete('cascade');
            $table->integer('jumlah_gram');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('makanan_resep');
        Schema::dropIfExists('reseps');
    }
};
