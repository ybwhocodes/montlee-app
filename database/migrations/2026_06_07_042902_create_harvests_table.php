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
        Schema::create('harvests', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('pond_id')->constrained('ponds')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('harvest_date');
            $table->integer('fish_count')->nullable();
            $table->decimal('harvest_qty_kg', 18, 2);
            $table->decimal('price_per_kg', 18, 2);
            $table->decimal('total_sales', 18, 2);
            $table->text('photo_url')->nullable(); // legacy single photo
            $table->json('photos')->nullable(); // multi-photo array of URLs
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('batch_id');
            $table->index('pond_id');
            $table->index('user_id');
            $table->index('harvest_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvests');
    }
};
