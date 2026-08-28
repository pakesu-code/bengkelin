<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Seed default warehouse without deleting existing data
        $exists = DB::table('warehouses')->where('code', 'GDG-001')->exists();
        if (!$exists) {
            DB::table('warehouses')->insert([
                'code' => 'GDG-001',
                'name' => 'Gudang Utama',
                'slug' => 'gudang-utama',
                'address' => 'Alamat Gudang Utama',
                'is_active' => true,
                'is_default' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $wid = DB::table('warehouses')->where('code', 'GDG-001')->value('id');

        // Backfill warehouse_stocks from products.stock_current (without deleting)
        $products = DB::table('products')->select('id','stock_current')->get();
        foreach ($products as $p) {
            $has = DB::table('warehouse_stocks')->where('warehouse_id',$wid)->where('product_id',$p->id)->exists();
            if (!$has) {
                DB::table('warehouse_stocks')->insert([
                    'warehouse_id' => $wid,
                    'product_id' => $p->id,
                    'qty' => $p->stock_current ?? 0,
                    'reserved_qty' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                // Init stock ledger OPENING if qty >0
                if (($p->stock_current ?? 0) > 0) {
                    DB::table('stock_ledgers')->insert([
                        'product_id' => $p->id,
                        'warehouse_id' => $wid,
                        'type' => 'OPENING',
                        'qty_in' => $p->stock_current,
                        'qty_out' => 0,
                        'balance' => $p->stock_current,
                        'notes' => 'Backfill dari stock_current existing',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Seed sample brands if empty
        if (DB::table('brands')->count() === 0) {
            foreach (['Toyota','Honda','Yamaha','Suzuki','Mitsubishi'] as $b) {
                DB::table('brands')->insert([
                    'name' => $b,
                    'slug' => \Illuminate\Support\Str::slug($b),
                    'code' => 'BRD-' . strtoupper(\Illuminate\Support\Str::random(4)),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // do not delete data on rollback
    }
};
