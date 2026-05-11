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
        Schema::create('booking_appointment_requests', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('booking_users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('booking_doctors')->cascadeOnDelete();
            $table->time('start');
            $table->time('end');
            $table->date('date');
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])
                ->default('pending');
            $table->string('reason', 255)->nullable();
            $table->string('clinic', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_appointment_requests');
    }
};
