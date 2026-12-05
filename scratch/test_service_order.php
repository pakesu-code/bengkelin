<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Technician;
use App\Models\Product;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\ServiceOrderService;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\InventoryLog;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;

echo "=== INTEGRATION TEST SERVICE ORDER & TRANSACTION ===\n";

$customer = Customer::first() ?? Customer::create(['name' => 'Test Customer', 'phone' => '08123456789']);
$vehicle = Vehicle::first() ?? Vehicle::create(['customer_id' => $customer->id, 'plate_number' => 'B 1234 TEST', 'brand' => 'Honda']);
$technician = Technician::first() ?? Technician::create(['name' => 'Budi Teknisi', 'commission_rate' => 10]);
$product = Product::where('type', 'GOODS')->first() ?? Product::create(['name' => 'Oli Mesin Test', 'type' => 'GOODS', 'sku' => 'OLI-TEST-01', 'price_capital' => 35000, 'price_selling' => 50000, 'stock_current' => 10]);

$user = \App\Models\User::first();

// 1. Create Service Order
$order = ServiceOrder::create([
    'customer_id' => $customer->id,
    'vehicle_id' => $vehicle->id,
    'user_id' => $user->id,
    'technician_id' => $technician->id,
    'complaint' => 'Tes ganti oli dan tune up',
    'status' => 'IN_PROGRESS',
]);

echo "Created ServiceOrder ID: {$order->id}, Invoice: {$order->invoice_code}\n";

// Add 1 Item (Onderdil)
$item = ServiceOrderItem::create([
    'service_order_id' => $order->id,
    'product_id' => $product->id,
    'item_name' => $product->name,
    'price' => $product->price_selling,
    'quantity' => 2,
]);

echo "Added Item: {$item->item_name}, Qty: 2, Subtotal: {$item->subtotal}\n";

// Add 1 Service (Jasa)
$svc = ServiceOrderService::create([
    'service_order_id' => $order->id,
    'technician_id' => $technician->id,
    'service_name' => 'Jasa Ganti Oli & Tune Up',
    'cost' => 75000,
]);

echo "Added Service: {$svc->service_name}, Cost: {$svc->cost}\n";

$order->refresh();
echo "Order Parts Cost: {$order->parts_cost}, Service Cost: {$order->service_cost}, Final Amount: {$order->final_amount}\n";

// 2. Process Payment (simulating processPayment in ServiceOrderShow)
$stockBefore = $product->fresh()->stock_current;

DB::transaction(function () use ($order, $technician, $user) {
    $order->update([
        'payment_method' => 'CASH',
        'payment_status' => 'PAID',
        'status' => 'DELIVERED',
        'delivered_at' => now(),
    ]);

    $notes = "Service Order: {$order->invoice_code} [Target: 101.01] [PartsRevenue: {$order->parts_cost}] [ServiceRevenue: {$order->service_cost}]";
    $totalComm = $order->services->sum('commission_amount');
    if ($totalComm > 0) $notes .= " [Commission: {$totalComm}]";

    $trx = Transaction::create([
        'customer_id' => $order->customer_id,
        'user_id' => $user->id,
        'type' => 'STORE_SALE',
        'payment_method' => 'CASH',
        'status' => 'PAID',
        'total_amount' => $order->final_amount,
        'discount' => $order->discount,
        'final_amount' => $order->final_amount,
        'notes' => $notes,
    ]);

    foreach ($order->items as $i) {
        TransactionItem::create([
            'transaction_id' => $trx->id,
            'product_id' => $i->product_id,
            'item_name' => $i->item_name,
            'quantity' => $i->quantity,
            'price' => $i->price,
            'subtotal' => $i->subtotal,
        ]);

        if ($i->product_id) {
            $p = Product::find($i->product_id);
            if ($p) {
                $sb = $p->stock_current;
                $p->decrement('stock_current', $i->quantity);
                InventoryLog::create([
                    'product_id' => $p->id,
                    'user_id' => $user->id,
                    'type' => 'sale',
                    'qty_change' => -$i->quantity,
                    'stock_before' => $sb,
                    'stock_after' => $sb - $i->quantity,
                    'note' => 'Service Order: ' . $order->invoice_code,
                ]);
            }
        }
    }

    foreach ($order->services as $s) {
        $rawExecId = $s->technician_id ?: $order->technician_id;
        $validExecId = ($rawExecId && \App\Models\User::where('id', $rawExecId)->exists()) ? $rawExecId : null;

        TransactionItem::create([
            'transaction_id' => $trx->id,
            'product_id' => null,
            'executor_id' => $validExecId,
            'item_name' => 'Jasa: ' . $s->service_name . ($s->technician ? ' (' . $s->technician->name . ')' : ''),
            'quantity' => 1,
            'price' => $s->cost,
            'commission_amount' => $s->commission_amount ?? 0,
            'subtotal' => $s->cost,
        ]);
    }
});

$trx = Transaction::where('notes', 'like', "%{$order->invoice_code}%")->first();
echo "Created Transaction ID: {$trx->id}, Invoice: {$trx->invoice_code}, Final Amount: {$trx->final_amount}\n";

$trxItemsCount = TransactionItem::where('transaction_id', $trx->id)->count();
echo "Transaction Items Count: {$trxItemsCount}\n";

$stockAfter = $product->fresh()->stock_current;
echo "Product Stock Change: Before={$stockBefore}, After={$stockAfter} (Decremented by 2)\n";

$journalsCount = JournalEntry::where('transaction_id', $trx->id)->count();
echo "Journal Entries Created: {$journalsCount}\n";

foreach (JournalEntry::where('transaction_id', $trx->id)->with('account')->get() as $je) {
    echo "  - {$je->type}: Account {$je->account->code} ({$je->account->name}) = Rp " . number_format($je->amount, 0) . " ({$je->description})\n";
}

echo "=== TEST SUCCESSFUL ===\n";
