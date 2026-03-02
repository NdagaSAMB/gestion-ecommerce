<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Ajouter les colonnes manquantes à la table products
try {
    Illuminate\Support\Facades\Schema::table('products', function ($table) {
        if (!Illuminate\Support\Facades\Schema::hasColumn('products', 'min_stock')) {
            $table->integer('min_stock')->default(0);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('products', 'cost_price')) {
            $table->decimal('cost_price', 10, 2)->default(0);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('products', 'sku')) {
            $table->string('sku')->unique();
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('products', 'image')) {
            $table->string('image')->nullable();
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('products', 'is_active')) {
            $table->boolean('is_active')->default(true);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('products', 'category_id')) {
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
        }
    });
    echo "Colonnes products ajoutées avec succès\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}

// Ajouter les colonnes manquantes à la table orders
try {
    Illuminate\Support\Facades\Schema::table('orders', function ($table) {
        if (!Illuminate\Support\Facades\Schema::hasColumn('orders', 'user_id')) {
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('orders', 'subtotal')) {
            $table->decimal('subtotal', 10, 2)->default(0);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('orders', 'tax_amount')) {
            $table->decimal('tax_amount', 10, 2)->default(0);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('orders', 'total')) {
            $table->decimal('total', 10, 2)->default(0);
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('orders', 'status')) {
            $table->string('status')->default('pending');
        }
        if (!Illuminate\Support\Facades\Schema::hasColumn('orders', 'notes')) {
            $table->text('notes')->nullable();
        }
    });
    echo "Colonnes orders ajoutées avec succès\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
