<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('position_title')->nullable()->after('role');
            $table->string('phone')->nullable()->after('position_title');
            $table->decimal('basic_salary', 12, 2)->default(0.00)->after('phone');
            $table->decimal('bonus_allowance', 12, 2)->default(0.00)->after('basic_salary');
            $table->string('bank_name')->nullable()->after('bonus_allowance');
            $table->string('bank_account')->nullable()->after('bank_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'position_title',
                'phone',
                'basic_salary',
                'bonus_allowance',
                'bank_name',
                'bank_account',
            ]);
        });
    }
};
