<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('map_configurations', function (Blueprint $table) {
            $table->id();
            $table->decimal('center_latitude', 10, 8)->default(-6.20000000);
            $table->decimal('center_longitude', 11, 8)->default(106.81666600);
            $table->unsignedTinyInteger('default_zoom')->default(13);
            $table->timestamps();
        });

        DB::table('map_configurations')->insert([
            'center_latitude' => -6.20000000,
            'center_longitude' => 106.81666600,
            'default_zoom' => 13,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('map_configurations');
    }
};
