<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_ponds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('pond_id')->constrained('ponds')->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('seed_qty');
            $table->string('status', 50)->default('ACTIVE');
            $table->timestamps();

            $table->unique(['batch_id', 'pond_id']);
            $table->index('batch_id');
            $table->index('pond_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_ponds');
    }
};
