<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Technician;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::firstOrCreate(
            ['email' => 'admin@bengkel.com'],
            [
                'name' => 'Admin Bengkel',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Kasir User
        User::firstOrCreate(
            ['email' => 'kasir@bengkel.com'],
            [
                'name' => 'Kasir Bengkel',
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Staff User
        User::firstOrCreate(
            ['email' => 'staff@bengkel.com'],
            [
                'name' => 'Staff Bengkel',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Categories
        $categories = ['Mesin', 'Kaki-kaki', 'Body & Paint', 'Kelistrikan', 'Rem & Bearing', 'Gear & Transmisi', 'Filter & Oli', 'Ban & Velg', 'Aksesoris', 'Lainnya'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat]);
        }

        // Units
        $units = [['name' => 'Pcs', 'abbreviation' => 'Pcs'], ['name' => 'Set', 'abbreviation' => 'Set'], ['name' => 'Liter', 'abbreviation' => 'L'], ['name' => 'Botol', 'abbreviation' => 'Btl'], ['name' => 'Box', 'abbreviation' => 'Box']];
        foreach ($units as $u) {
            Unit::firstOrCreate(['name' => $u['name']], $u);
        }

        // Supplier
        Supplier::firstOrCreate(['name' => 'Supplier Default'], [
            'contact_person' => 'Supplier',
            'phone' => '08123456789',
            'address' => 'Alamat Supplier',
            'is_active' => true,
        ]);

        // Technicians
        Technician::firstOrCreate(['name' => 'Teknisi Umum'], [
            'phone' => '08111111111',
            'specialization' => 'Umum',
            'commission_rate' => 10,
            'is_active' => true,
        ]);

        // Sample Customer
        $customer = Customer::firstOrCreate(['name' => 'Pelanggan Umum'], [
            'phone' => '08222222222',
            'address' => 'Alamat Pelanggan',
        ]);

        // Sample Vehicle
        Vehicle::firstOrCreate(['plate_number' => 'B 1234 ABC'], [
            'customer_id' => $customer->id,
            'brand' => 'Toyota',
            'type' => 'Avanza',
            'year' => '2020',
            'color' => 'Putih',
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Login: admin@bengkel.com / password');
    }
}
