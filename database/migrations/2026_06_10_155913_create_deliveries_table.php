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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->onDelete('cascade');
            $table->foreignId('rider_id')->nullable()->constrained('users'); // Assigned dynamically later
            $table->enum('status', ['assigned', 'picked_up', 'completed', 'failed'])->default('assigned');
            $table->string('otp_code')->nullable(); // Encrypted or plain text temporary verification token
            $table->timestamp('otp_expires_at')->nullable();
            $table->enum('verification_method', ['otp', 'photo_fallback'])->nullable();
            $table->string('fallback_photo_path')->nullable(); // S3 storage path
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
