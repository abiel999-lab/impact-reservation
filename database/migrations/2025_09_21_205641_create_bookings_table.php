<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('service_id')->constrained()->cascadeOnUpdate();

            // snapshot service
            $table->string('service_name', 160);
            $table->string('service_category', 120);
            $table->text('service_description')->nullable();

            $table->decimal('price', 12, 2);
            $table->date('scheduled_date');
            $table->time('scheduled_time')->nullable();
            $table->unsignedInteger('queue_number'); // unik per hari

            $table->enum('status', ['pending','in_progress','done','canceled'])->default('pending');
            $table->enum('payment_status', ['unpaid','paid'])->default('unpaid');
            $table->enum('payment_method', ['qris'])->default('qris');
            $table->timestamp('paid_at')->nullable();

            $table->string('customer_name', 120)->nullable();
            $table->string('customer_phone', 40)->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('scheduled_date');
            $table->index(['status','payment_status']);
            $table->unique(['scheduled_date','queue_number']); // antrian unik per hari
        });
    }

    public function down(): void {
        Schema::dropIfExists('bookings');
    }
};
