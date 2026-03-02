<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class EcommerceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Désactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Vider les tables existantes
        OrderItem::truncate();
        Order::truncate();
        Product::truncate();
        Customer::truncate();
        Category::truncate();

        // Réactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Créer des catégories
        $categories = [
            ['name' => 'Électronique', 'slug' => 'electronique'],
            ['name' => 'Vêtements', 'slug' => 'vetements'],
            ['name' => 'Maison', 'slug' => 'maison'],
            ['name' => 'Sports', 'slug' => 'sports'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Créer des produits
        $electronics = Category::where('name', 'Électronique')->first();
        $clothing = Category::where('name', 'Vêtements')->first();

        $products = [
            [
                'name' => 'Smartphone Pro',
                'sku' => 'PHONE-001',
                'description' => 'Smartphone haute performance',
                'price' => 899.99,
                'cost_price' => 600.00,
                'stock' => 50,
                'min_stock' => 10,
                'category_id' => $electronics->id,
                'is_active' => true
            ],
            [
                'name' => 'Laptop Ultra',
                'sku' => 'LAPTOP-001',
                'description' => 'Ordinateur portable ultra léger',
                'price' => 1299.99,
                'cost_price' => 900.00,
                'stock' => 25,
                'min_stock' => 5,
                'category_id' => $electronics->id,
                'is_active' => true
            ],
            [
                'name' => 'T-Shirt Premium',
                'sku' => 'SHIRT-001',
                'description' => 'T-shirt en coton bio',
                'price' => 29.99,
                'cost_price' => 15.00,
                'stock' => 100,
                'min_stock' => 20,
                'category_id' => $clothing->id,
                'is_active' => true
            ],
            [
                'name' => 'Jean Slim Fit',
                'sku' => 'JEAN-001',
                'description' => 'Jean slim fit confortable',
                'price' => 79.99,
                'cost_price' => 40.00,
                'stock' => 60,
                'min_stock' => 15,
                'category_id' => $clothing->id,
                'is_active' => true
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Créer des clients
        $customers = [
            [
                'first_name' => 'Jean',
                'last_name' => 'Dupont',
                'email' => 'jean.dupont@email.com',
                'phone' => '0123456789',
                'address' => '123 Rue de la République',
                'city' => 'Paris',
                'postal_code' => '75001',
                'country' => 'France',
                'type' => 'individual',
                'is_active' => true,
                'credit_limit' => 1000.00
            ],
            [
                'first_name' => 'Marie',
                'last_name' => 'Martin',
                'email' => 'marie.martin@email.com',
                'phone' => '0234567890',
                'address' => '456 Avenue des Champs-Élysées',
                'city' => 'Paris',
                'postal_code' => '75008',
                'country' => 'France',
                'type' => 'individual',
                'is_active' => true,
                'credit_limit' => 2000.00
            ],
            [
                'first_name' => 'Contact',
                'last_name' => 'Société',
                'email' => 'contact@societe.com',
                'phone' => '0345678901',
                'address' => '789 Boulevard Business',
                'city' => 'Lyon',
                'postal_code' => '69000',
                'country' => 'France',
                'company_name' => 'Société ABC',
                'tax_id' => 'FR12345678901',
                'type' => 'company',
                'is_active' => true,
                'credit_limit' => 5000.00
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Créer quelques commandes
        $customer1 = Customer::first();
        $product1 = Product::where('sku', 'PHONE-001')->first();
        $product2 = Product::where('sku', 'LAPTOP-001')->first();

        $order1 = Order::create([
            'customer_id' => $customer1->id,
            'user_id' => null,
            'total' => 1115.97,
            'status' => 'pending'
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $product1->id,
            'quantity' => 1,
            'price' => 899.99,
            'total' => 899.99
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $product2->id,
            'quantity' => 1,
            'price' => 29.99,
            'total' => 29.99
        ]);

        // Mettre à jour le stock
        $product1->decrement('stock', 1);
        $product2->decrement('stock', 1);
    }
}
