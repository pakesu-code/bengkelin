<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Account;

echo "=== AKUN REVENUE (PENDAPATAN) ===\n";
foreach (Account::where('type', 'REVENUE')->orderBy('code')->get() as $acc) {
    echo "{$acc->code} - {$acc->name} [Normal: {$acc->normal_balance}]\n";
}
