<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('vendor_profiles')->cascadeOnDelete();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('commission_rate', 5, 2); // e.g. 10.00%
            $table->decimal('commission_amount', 12, 2); // platform fee
            $table->decimal('vendor_earnings', 12, 2); // subtotal - commission_amount
            $table->string('status')->default('pending'); // pending, processing, shipped, delivered, cancelled
            $table->string('tracking_number')->nullable();
            $table->string('shipping_carrier')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_orders');
    }
};
