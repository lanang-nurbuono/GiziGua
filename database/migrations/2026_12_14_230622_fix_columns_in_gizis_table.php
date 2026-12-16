<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gizis', function (Blueprint $table) {
            $table->foreignId('makanan_id')
                  ->constrained('makanans')
                  ->cascadeOnDelete();

            $table->decimal('kalori', 8, 2);
            $table->decimal('protein', 8, 2);
            $table->decimal('lemak', 8, 2);
            $table->decimal('karbohidrat', 8, 2);
            $table->decimal('serat', 8, 2);
        });
    }

    public function down(): void
    {
        Schema::table('gizis', function (Blueprint $table) {
            $table->dropForeign(['makanan_id']);
            $table->dropColumn([
                'makanan_id',
                'kalori',
                'protein',
                'lemak',
                'karbohidrat',
                'serat'
            ]);
        });
    }
};