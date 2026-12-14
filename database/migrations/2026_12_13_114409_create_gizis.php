
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gizis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('makanan_id')
                ->unique()
                ->constrained('makanans')
                ->cascadeOnDelete();

            $table->decimal('kalori', 8, 2)->default(0);
            $table->decimal('protein', 8, 2)->default(0);
            $table->decimal('lemak', 8, 2)->default(0);
            $table->decimal('karbohidrat', 8, 2)->default(0);
            $table->decimal('serat', 8, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gizis');
    }
};
