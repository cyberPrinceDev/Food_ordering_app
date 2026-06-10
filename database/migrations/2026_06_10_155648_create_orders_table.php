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
       Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('delivery_zone_id')->constrained('delivery_zones'); // Zone for financial pricing calculation
            $table->text('delivery_address'); // Text field for detailed rider navigation instructions
            $table->enum('status', ['pending_payment', 'paid', 'ready_for_pickup', 'out_for_delivery', 'delivered', 'cancelled'])->default('pending_payment');
            $table->decimal('food_subtotal', 10, 2);
            $table->decimal('delivery_fee', 10, 2); // Captured historical record
            $table->decimal('total_amount', 10, 2); // food_subtotal + delivery_fee
            $table->string('payment_reference')->unique()->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
