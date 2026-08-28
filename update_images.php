<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Mapping produk ke Unsplash photo ID yang relevan dengan onderdil motor/mobil
// Format: https://images.unsplash.com/photo-{id}?w=300&h=300&fit=crop&auto=format
$imageMap = [
    1  => 'photo-1558618666-fcd25c85cd64', // Oli mesin / motor oil botol
    2  => 'photo-1631397833253-cba80dc94ddf', // Filter oli
    3  => 'photo-1517524008697-84bbe3c3fd98', // Kampas rem depan / brake disc
    4  => 'photo-1603706884575-70e22d2be1d0', // Kampas rem belakang
    5  => 'photo-1610986604011-bce43d8e6ce6', // Busi / spark plug
    6  => 'photo-1609770231080-e321deccc34c', // Aki mobil / car battery
    7  => 'photo-1558618666-fcd25c85cd64', // Ban mobil/motor
    8  => 'photo-1492144534655-ae79c964c9d7', // Velg racing
    9  => 'photo-1647877082988-2ac2de56c72a', // Shockbreaker depan
    10 => 'photo-1647877082988-2ac2de56c72a', // Shockbreaker belakang
    11 => 'photo-1594736797933-d0501ba2fe65', // Bearing roda
    12 => 'photo-1558618666-fcd25c85cd64', // V-Belt
    13 => 'photo-1517524008697-84bbe3c3fd98', // Kopling
    14 => 'photo-1519641471654-76ce0107ad1b', // Radiator coolant
    15 => 'photo-1621135802920-133df287f89c', // Lampu LED
    16 => 'photo-1558618666-fcd25c85cd64', // Spion
    17 => 'photo-1558618666-fcd25c85cd64', // Spion kanan
    18 => 'photo-1492144534655-ae79c964c9d7', // Kaca film
    19 => 'photo-1558618666-fcd25c85cd64', // Wiper
    20 => 'photo-1594736797933-d0501ba2fe65', // Bearing kruk as
    21 => 'photo-1594736797933-d0501ba2fe65', // Piston kit
    22 => 'photo-1631397833253-cba80dc94ddf', // Gasket set
    23 => 'photo-1631397833253-cba80dc94ddf', // Seal oli
    24 => 'photo-1631397833253-cba80dc94ddf', // Filter udara
    25 => 'photo-1631397833253-cba80dc94ddf', // Filter bensin
    26 => 'photo-1517524008697-84bbe3c3fd98', // Selang rem
    27 => 'photo-1517524008697-84bbe3c3fd98', // Master rem
    28 => 'photo-1621135802920-133df287f89c', // Bohlam sein
    29 => 'photo-1558618666-fcd25c85cd64', // Klakson
    30 => 'photo-1610986604011-bce43d8e6ce6', // CDI racing
    31 => 'photo-1558618666-fcd25c85cd64', // Oli shell
    32 => 'photo-1517524008697-84bbe3c3fd98', // Kampas rem depan
    33 => 'photo-1610986604011-bce43d8e6ce6', // Busi NGK
    34 => 'photo-1631397833253-cba80dc94ddf', // Filter udara
    35 => 'photo-1594736797933-d0501ba2fe65', // Rantai keteng
];

// Kelompok gambar berdasarkan jenis onderdil yang lebih spesifik - pakai picsum dengan seed relevan
$specificImages = [
    1  => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',   // Engine oil
    2  => 'https://images.unsplash.com/photo-1631397833253-cba80dc94ddf?w=400&h=400&fit=crop', // Oil filter
    3  => 'https://images.unsplash.com/photo-1603706884575-70e22d2be1d0?w=400&h=400&fit=crop', // Brake pad
    4  => 'https://images.unsplash.com/photo-1603706884575-70e22d2be1d0?w=400&h=400&fit=crop', // Brake pad
    5  => 'https://images.unsplash.com/photo-1610986604011-bce43d8e6ce6?w=400&h=400&fit=crop', // Spark plug
    6  => 'https://images.unsplash.com/photo-1609770231080-e321deccc34c?w=400&h=400&fit=crop', // Battery
    7  => 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=400&h=400&fit=crop', // Tires
    8  => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=400&h=400&fit=crop', // Alloy wheel
    9  => 'https://images.unsplash.com/photo-1647877082988-2ac2de56c72a?w=400&h=400&fit=crop', // Shock absorber
    10 => 'https://images.unsplash.com/photo-1647877082988-2ac2de56c72a?w=400&h=400&fit=crop', // Shock absorber
    11 => 'https://images.unsplash.com/photo-1594736797933-d0501ba2fe65?w=400&h=400&fit=crop', // Bearing
    12 => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',   // Belt
    13 => 'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?w=400&h=400&fit=crop', // Engine parts
    14 => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=400&h=400&fit=crop', // Radiator
    15 => 'https://images.unsplash.com/photo-1621135802920-133df287f89c?w=400&h=400&fit=crop', // Headlight LED
    16 => 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=400&h=400&fit=crop', // Side mirror
    17 => 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=400&h=400&fit=crop', // Side mirror
    18 => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=400&h=400&fit=crop', // Car window
    19 => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',   // Wiper
    20 => 'https://images.unsplash.com/photo-1594736797933-d0501ba2fe65?w=400&h=400&fit=crop', // Crankshaft bearing
    21 => 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=400&h=400&fit=crop', // Piston
    22 => 'https://images.unsplash.com/photo-1631397833253-cba80dc94ddf?w=400&h=400&fit=crop', // Gasket
    23 => 'https://images.unsplash.com/photo-1631397833253-cba80dc94ddf?w=400&h=400&fit=crop', // Oil seal
    24 => 'https://images.unsplash.com/photo-1631397833253-cba80dc94ddf?w=400&h=400&fit=crop', // Air filter
    25 => 'https://images.unsplash.com/photo-1631397833253-cba80dc94ddf?w=400&h=400&fit=crop', // Fuel filter
    26 => 'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?w=400&h=400&fit=crop', // Brake hose
    27 => 'https://images.unsplash.com/photo-1603706884575-70e22d2be1d0?w=400&h=400&fit=crop', // Master brake
    28 => 'https://images.unsplash.com/photo-1621135802920-133df287f89c?w=400&h=400&fit=crop', // Bulb
    29 => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',   // Horn
    30 => 'https://images.unsplash.com/photo-1610986604011-bce43d8e6ce6?w=400&h=400&fit=crop', // CDI ignition
    31 => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',   // Motor oil
    32 => 'https://images.unsplash.com/photo-1603706884575-70e22d2be1d0?w=400&h=400&fit=crop', // Brake pad
    33 => 'https://images.unsplash.com/photo-1610986604011-bce43d8e6ce6?w=400&h=400&fit=crop', // Spark plug
    34 => 'https://images.unsplash.com/photo-1631397833253-cba80dc94ddf?w=400&h=400&fit=crop', // Air filter
    35 => 'https://images.unsplash.com/photo-1594736797933-d0501ba2fe65?w=400&h=400&fit=crop', // Chain
];

$products = \App\Models\Product::get();
$updated = 0;

foreach ($products as $p) {
    $url = $specificImages[$p->id] ?? 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop';
    $p->update(['image_path' => $url]);
    echo "Updated: [{$p->id}] {$p->name}\n";
    $updated++;
}

echo "\nTotal updated: $updated products\n";
