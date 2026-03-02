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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('cost_price', 8, 2)->nullable()->after('price');
            $table->integer('min_stock')->default(0)->after('stock');
            $table->string('sku')->unique()->after('min_stock');
            $table->boolean('is_active')->default(true)->after('image');
            $table->foreignId('category_id')->nullable()->after('is_active')->constrained()->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['cost_price', 'min_stock', 'sku', 'is_active', 'category_id']);
        });
    }
};
