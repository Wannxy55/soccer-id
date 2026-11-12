<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('field_id')->constrained()->cascadeOnDelete();
            $table->date('booking_date');
            $table->time('start_time');
            $table->integer('duration');
            $table->time('end_time')->nullable();
            $table->decimal('total_price', 12, 2);
            $table->enum('status', [
                'pending',
                'pending_payment',
                'pending_confirmation',
                'confirmed',
                'rejected',
                'cancelled',
                'completed'
            ])->default('pending');
            $table->string('payment_proof')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
