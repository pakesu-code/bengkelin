<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ServiceOrder;

echo "Filesystem class: " . get_class(app('files')) . "\n";

view()->share('errors', new \Illuminate\Support\ViewErrorBag);
$orders = ServiceOrder::with(['customer', 'vehicle', 'technician'])->paginate(5);
$html = view('livewire.bengkel.service-order-index', ['orders' => $orders])->render();

echo "SUCCESS: View compiled and rendered cleanly without rename error! Length: " . strlen($html) . " bytes\n";
