<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$trx = App\Models\Transaction::with(['items.product', 'customer', 'cashier', 'journalEntries.account'])
    ->whereIn('type', ['SALES_RETURN', 'ITEM_EXCHANGE'])
    ->first();

if (!$trx) {
    // create temporary dummy model instance for testing view render
    $trx = new App\Models\Transaction([
        'invoice_code' => 'TRX/20261003/RET001',
        'type' => 'SALES_RETURN',
        'payment_method' => 'CASH',
        'final_amount' => 50000,
        'notes' => 'Test Retur Penjualan'
    ]);
}

$html = view('print.store-return', ['transaction' => $trx])->render();
echo "Rendered print.store-return successfully! Bytes: " . strlen($html) . PHP_EOL;
