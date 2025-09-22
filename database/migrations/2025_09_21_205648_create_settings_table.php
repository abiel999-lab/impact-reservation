<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->enum('qris_mode', ['manual'])->default('manual');
            $table->string('qris_static_image_path')->nullable();
            $table->string('timezone', 64)->default('Asia/Jakarta');
            $table->json('opening_hours')->nullable();
            $table->string('address', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('settings');
    }
};
