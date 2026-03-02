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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('tracking_number')->nullable();
            $table->string('carrier');
            $table->enum('status', ['preparing', 'shipped', 'in_transit', 'delivered', 'cancelled'])->default('preparing');
            $table->decimal('shipping_cost', 8, 2)->default(0);
            $table->text('shipping_address');
            $table->datetime('shipped_date')->nullable();
            $table->datetime('delivered_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
