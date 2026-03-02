<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2);
        $table->decimal('cost_price', 8, 2)->nullable();
        $table->integer('stock');
        $table->integer('min_stock')->default(0);
        $table->string('sku')->unique();
        $table->string('image')->nullable();
        $table->boolean('is_active')->default(true);
        $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
