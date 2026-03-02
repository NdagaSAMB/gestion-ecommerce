<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Créer la table orders si elle n'existe pas
try {
    if (!Illuminate\Support\Facades\Schema::hasTable('orders')) {
        Illuminate\Support\Facades\Schema::create('orders', function ($table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        echo "Table orders créée avec succès\n";
    }
} catch (Exception $e) {
    echo "Erreur orders: " . $e->getMessage() . "\n";
}

// Créer les autres tables manquantes
$tables = [
    'order_items' => function ($table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained();
        $table->integer('quantity');
        $table->decimal('unit_price', 10, 2);
        $table->decimal('total_price', 10, 2);
        $table->timestamps();
    },
    'customers' => function ($table) {
        $table->id();
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email')->unique();
        $table->string('phone')->nullable();
        $table->text('address')->nullable();
        $table->string('city')->nullable();
        $table->string('postal_code')->nullable();
        $table->string('country')->nullable();
        $table->string('company_name')->nullable();
        $table->string('tax_id')->nullable();
        $table->enum('type', ['individual', 'company'])->default('individual');
        $table->boolean('is_active')->default(true);
        $table->decimal('credit_limit', 10, 2)->default(0);
        $table->timestamps();
    },
    'invoices' => function ($table) {
        $table->id();
        $table->foreignId('order_id')->constrained();
        $table->foreignId('customer_id')->constrained();
        $table->string('invoice_number')->unique();
        $table->date('issue_date');
        $table->date('due_date');
        $table->decimal('subtotal', 10, 2);
        $table->decimal('tax_amount', 10, 2);
        $table->decimal('total', 10, 2);
        $table->string('status')->default('sent');
        $table->timestamps();
    },
    'payments' => function ($table) {
        $table->id();
        $table->foreignId('order_id')->nullable()->constrained();
        $table->foreignId('invoice_id')->nullable()->constrained();
        $table->decimal('amount', 10, 2);
        $table->string('payment_method');
        $table->date('payment_date');
        $table->string('status')->default('completed');
        $table->string('transaction_id')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    },
    'shipments' => function ($table) {
        $table->id();
        $table->foreignId('order_id')->constrained();
        $table->string('tracking_number')->unique();
        $table->string('carrier');
        $table->date('shipping_date');
        $table->date('estimated_delivery');
        $table->string('status')->default('shipped');
        $table->text('notes')->nullable();
        $table->timestamps();
    },
    'stock_movements' => function ($table) {
        $table->id();
        $table->foreignId('product_id')->constrained();
        $table->enum('type', ['in', 'out', 'adjustment']);
        $table->integer('quantity');
        $table->integer('previous_stock');
        $table->integer('new_stock');
        $table->string('reason');
        $table->text('notes')->nullable();
        $table->foreignId('user_id')->nullable()->constrained();
        $table->timestamps();
    },
    'campaigns' => function ($table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->enum('type', ['discount', 'promotion', 'newsletter']);
        $table->date('start_date');
        $table->date('end_date');
        $table->decimal('budget', 10, 2)->default(0);
        $table->string('target_audience')->default('all');
        $table->string('status')->default('draft');
        $table->string('discount_type')->nullable();
        $table->decimal('discount_value', 10, 2)->default(0);
        $table->timestamps();
    }
];

foreach ($tables as $tableName => $callback) {
    try {
        if (!Illuminate\Support\Facades\Schema::hasTable($tableName)) {
            Illuminate\Support\Facades\Schema::create($tableName, $callback);
            echo "Table $tableName créée avec succès\n";
        }
    } catch (Exception $e) {
        echo "Erreur $tableName: " . $e->getMessage() . "\n";
    }
}
