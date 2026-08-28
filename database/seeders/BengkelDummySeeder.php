<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Technician;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\ServiceOrderService;
use Illuminate\Support\Facades\Hash;

class BengkelDummySeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Database\Eloquent\Model::preventLazyLoading(false);
        $faker = \Faker\Factory::create('id_ID');

        // Categories sudah ada, pastikan lengkap
        $cats = ['Mesin','Kaki-kaki','Body & Paint','Kelistrikan','Rem & Bearing','Gear & Transmisi','Filter & Oli','Ban & Velg','Aksesoris','Lainnya'];
        foreach ($cats as $c) Category::firstOrCreate(['name' => $c]);

        $catIds = Category::pluck('id')->toArray();
        $supId = Supplier::first()->id ?? Supplier::create(['name'=>'Supplier Default','phone'=>'08123456789','is_active'=>true])->id;
        $unitIds = Unit::pluck('id')->toArray();
        if (empty($unitIds)) {
            $u = Unit::create(['name'=>'Pcs','abbreviation'=>'Pcs']);
            $unitIds = [$u->id];
        }

        // Technicians
        $specs = ['Mesin','Kaki-kaki','Kelistrikan','Body','Umum','Transmisi'];
        for ($i=0;$i<8;$i++) {
            Technician::firstOrCreate(['name' => $faker->name], [
                'phone' => $faker->phoneNumber,
                'specialization' => $faker->randomElement($specs),
                'commission_rate' => $faker->randomElement([5,10,15]),
                'is_active' => true,
            ]);
        }
        // pastikan minimal ada 5
        $techIds = Technician::pluck('id')->toArray();

        // Customers + Vehicles
        $brands = [
            ['Toyota','Avanza'], ['Toyota','Innova'], ['Honda','Brio'], ['Honda','Jazz'], ['Suzuki','Ertiga'],
            ['Daihatsu','Xenia'], ['Mitsubishi','Xpander'], ['Nissan','Livina'], ['Yamaha','NMAX'], ['Honda','Vario'],
        ];
        $customers = [];
        for ($i=0;$i<20;$i++) {
            $c = Customer::create([
                'name' => $faker->name,
                'phone' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'address' => $faker->address,
                'is_active' => true,
            ]);
            $customers[] = $c;
            $numVehicles = rand(1,2);
            for ($v=0;$v<$numVehicles;$v++) {
                [$brand,$type] = $faker->randomElement($brands);
                Vehicle::create([
                    'customer_id' => $c->id,
                    'brand' => $brand,
                    'type' => $type,
                    'year' => (string) rand(2015,2024),
                    'plate_number' => strtoupper($faker->randomLetter.$faker->randomLetter.' '.rand(1000,9999).' '.$faker->randomLetter.$faker->randomLetter.$faker->randomLetter),
                    'color' => $faker->randomElement(['Hitam','Putih','Silver','Merah','Biru','Abu-abu']),
                ]);
            }
        }
        // tambah pelanggan umum yg sudah ada tetap dipakai
        $allVehicles = Vehicle::all();

        // Products - Onderdil
        $onderdils = [
            ['Oli Mesin Shell 4L', 280000, 350000], ['Filter Oli Toyota', 45000, 75000], ['Kampas Rem Depan', 180000, 250000],
            ['Kampas Rem Belakang', 160000, 230000], ['Busi NGK', 25000, 45000], ['Aki GS 45Ah', 650000, 850000],
            ['Ban Bridgestone 185/65', 550000, 750000], ['Velg Racing 15"', 800000, 1100000], ['Shockbreaker Depan', 450000, 650000],
            ['Shockbreaker Belakang', 400000, 600000], [' bearing Roda', 75000, 120000], ['V-Belt', 85000, 130000],
            ['Kanvas Kopling Set', 900000, 1300000], ['Radiator Coolant 4L', 80000, 120000], ['Lampu Depan LED', 150000, 250000],
            ['Spion Kiri', 80000, 130000], ['Spion Kanan', 80000, 130000], ['Kaca Film', 300000, 500000],
            ['Wiper Blade', 40000, 70000], ['Bearing Kruk As', 120000, 180000], ['Piston Kit', 350000, 500000],
            ['Gasket Set', 90000, 140000], ['Seal Oli', 15000, 30000], ['Filter Udara', 60000, 95000],
            ['Filter Bensin', 50000, 85000], ['Selang Rem', 40000, 75000], ['Master Rem', 250000, 380000],
            ['Bohlam Sein', 15000, 30000], ['Klakson Hella', 120000, 180000], ['CDI Racing', 250000, 400000],
        ];
        foreach ($onderdils as [$name,$cap,$sell]) {
            Product::firstOrCreate(['sku' => strtoupper(substr(md5($name),0,6))], [
                'type' => 'GOODS',
                'category_id' => $faker->randomElement($catIds),
                'unit_id' => $faker->randomElement($unitIds),
                'supplier_id' => $supId,
                'name' => $name,
                'price_capital' => $cap,
                'price_selling' => $sell,
                'stock_current' => rand(10,80),
                'stock_min_alert' => 5,
                'is_active' => true,
            ]);
        }
        $products = Product::where('type','GOODS')->get();

        $adminId = \App\Models\User::first()->id ?? 1;

        // Service Orders 25 dummy
        $statuses = ['PENDING','IN_PROGRESS','WAITING_PARTS','COMPLETED','DELIVERED'];
        $complaints = ['Ganti oli + tune up','Rem berbunyi','AC tidak dingin','Mesin brebet','Ganti kampas rem','Servis rutin 10rb KM','Ganti ban','Kelistrikan error','Overheat','Kopling selip'];
        $diagnoses = ['Perlu ganti oli dan filter','Kampas rem tipis','Freon habis','Busi kotor','Perlu spooring','Ban aus','Kabel putus','Radiator bocor','Kampas kopling aus', null];

        for ($i=0;$i<25;$i++) {
            $customer = $faker->randomElement($customers);
            $vehicle = Vehicle::where('customer_id',$customer->id)->inRandomOrder()->first() ?? $allVehicles->random();
            $tech = $faker->randomElement($techIds);
            $status = $faker->randomElement($statuses);
            $order = ServiceOrder::create([
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'user_id' => $adminId,
                'technician_id' => $tech,
                'complaint' => $faker->randomElement($complaints),
                'diagnosis' => $faker->randomElement($diagnoses),
                'status' => $status,
                'payment_status' => in_array($status,['DELIVERED']) ? 'PAID' : $faker->randomElement(['UNPAID','UNPAID','PAID']),
                'payment_method' => $faker->randomElement(['CASH','TRANSFER','DEBT','QRIS']),
                'discount' => $faker->randomElement([0,0,0,10000,25000]),
                'notes' => $faker->optional()->sentence,
                'started_at' => in_array($status,['IN_PROGRESS','WAITING_PARTS','COMPLETED','DELIVERED']) ? $faker->dateTimeThisMonth() : null,
                'completed_at' => in_array($status,['COMPLETED','DELIVERED']) ? $faker->dateTimeThisMonth() : null,
                'delivered_at' => $status==='DELIVERED' ? $faker->dateTimeThisMonth() : null,
                'created_at' => $faker->dateTimeBetween('-30 days','now'),
            ]);

            // items 1-4 onderdil random
            $numItems = rand(1,4);
            $picked = $products->random($numItems);
            foreach ($picked as $p) {
                $qty = rand(1,3);
                ServiceOrderItem::create([
                    'service_order_id' => $order->id,
                    'product_id' => $p->id,
                    'item_name' => $p->name,
                    'quantity' => $qty,
                    'price' => $p->price_selling,
                    'subtotal' => $qty * $p->price_selling,
                ]);
            }
            // services 1-2 jasa
            $jasas = ['Tune Up','Ganti Oli','Spooring','Balancing','Servis Rem','Servis AC','Overhaul Mesin','Ganti Kampas','Cuci Mobil'];
            $numSvc = rand(1,2);
            for ($s=0;$s<$numSvc;$s++) {
                ServiceOrderService::create([
                    'service_order_id' => $order->id,
                    'technician_id' => $tech,
                    'service_name' => $faker->randomElement($jasas),
                    'cost' => $faker->randomElement([50000,75000,100000,150000,250000]),
                ]);
            }
            $order->recalculateTotal();
            // kurangi stok untuk item yg dipakai jika status delivered/completed
            if (in_array($status,['COMPLETED','DELIVERED'])) {
                foreach ($order->items as $it) {
                    $prod = $it->product;
                    if ($prod) $prod->decrement('stock_current', min($it->quantity, $prod->stock_current));
                }
            }
        }

        $this->command->info('Dummy data selesai: '.Customer::count().' pelanggan, '.Vehicle::count().' kendaraan, '.Product::count().' produk, '.ServiceOrder::count().' service order.');
    }
}
