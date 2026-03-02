<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customers = [
            [
                'name' => 'Jean Dupont',
                'email' => 'jean.dupont@email.com',
                'phone' => '01 23 45 67 89',
                'address' => '123 Rue de la Paix',
                'city' => 'Paris',
                'country' => 'France',
                'is_active' => true,
            ],
            [
                'name' => 'Marie Martin',
                'email' => 'marie.martin@email.com',
                'phone' => '02 34 56 78 90',
                'address' => '456 Avenue des Champs-Élysées',
                'city' => 'Paris',
                'country' => 'France',
                'is_active' => true,
            ],
            [
                'name' => 'Pierre Bernard',
                'email' => 'pierre.bernard@email.com',
                'phone' => '03 45 67 89 01',
                'address' => '789 Boulevard Saint-Michel',
                'city' => 'Lyon',
                'country' => 'France',
                'is_active' => true,
            ],
            [
                'name' => 'Sophie Leroy',
                'email' => 'sophie.leroy@email.com',
                'phone' => '04 56 78 90 12',
                'address' => '321 Place de la Concorde',
                'city' => 'Marseille',
                'country' => 'France',
                'is_active' => true,
            ],
            [
                'name' => 'Antoine Petit',
                'email' => 'antoine.petit@email.com',
                'phone' => '05 67 89 01 23',
                'address' => '654 Rue du Commerce',
                'city' => 'Bordeaux',
                'country' => 'France',
                'is_active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}