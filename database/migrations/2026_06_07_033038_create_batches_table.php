<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique();
            $table->string('name', 150);
            $table->date('seed_date');
            $table->integer('total_seed');
            $table->string('fish_type', 100)->nullable();
            $table->string('seed_size', 50)->nullable();
            $table->string('supplier', 150)->nullable();
            $table->decimal('seed_price', 18, 2)->nullable();
            $table->string('status', 50)->default('PREPARATION');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('seed_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
