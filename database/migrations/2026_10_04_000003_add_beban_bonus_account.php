<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Account;

return new class extends Migration
{
    public function up(): void
    {
        Account::firstOrCreate(
            ['code' => '502.02'],
            [
                'name' => 'BEBAN BONUS',
                'type' => 'EXPENSE',
                'normal_balance' => 'DEBIT',
                'is_system' => true,
            ]
        );
    }

    public function down(): void
    {
        Account::where('code', '502.02')->delete();
    }
};
