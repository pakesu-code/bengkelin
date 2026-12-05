<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Account;

echo "=== AKUN EXPENSE (BEBAN) ===\n";
foreach (Account::where('type', 'EXPENSE')->orderBy('code')->get() as $acc) {
    echo "{$acc->code} - {$acc->name} [Normal: {$acc->normal_balance}]\n";
}
