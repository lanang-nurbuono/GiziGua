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
              ->after('id')
              ->constrained('makanans')
              ->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::table('gizis', function (Blueprint $table) {
        $table->dropForeign(['makanan_id']);
        $table->dropColumn('makanan_id');
    });
}
};
