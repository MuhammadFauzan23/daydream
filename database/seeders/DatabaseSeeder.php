<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Account};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(['username' => 'admin'], ['name' => 'Administrator Daydream', 'email' => 'admin@daydream.test', 'password' => Hash::make('password'), 'business_name' => 'UMKM Saya', 'role' => 'Pemilik']);
        $accounts = [
            ['101', 'Kas di Tangan', 'Asset', 'Debit'],
            ['105', 'Kas di Bank', 'Asset', 'Debit'],
            ['126', 'Persediaan', 'Asset', 'Debit'],
            ['129', 'Sewa Dibayar di Muka', 'Asset', 'Debit'],
            ['130', 'Asuransi Dibayar di Muka', 'Asset', 'Debit'],
            ['153', 'Perlengkapan', 'Asset', 'Debit'],
            ['200', 'Utang Wesel', 'Liability', 'Credit'],
            ['201', 'Utang Usaha', 'Liability', 'Credit'],
            ['212', 'Utang Gaji', 'Liability', 'Credit'],
            ['311', 'Modal', 'Equity', 'Credit'],
            ['332', 'Prive', 'Equity', 'Debit'],
            ['400', 'Pendapatan Jasa', 'Revenue', 'Credit'],
            ['401', 'Penjualan', 'Revenue', 'Credit'],
            ['610', 'Beban Iklan', 'Expense', 'Debit'],
            ['621', 'Beban Penyusutan', 'Expense', 'Debit'],
            ['631', 'Beban Persediaan', 'Expense', 'Debit'],
            ['726', 'Beban Gaji', 'Expense', 'Debit'],
            ['729', 'Beban Sewa', 'Expense', 'Debit'],
            ['731', 'Beban Utilitas', 'Expense', 'Debit'],
            ['740', 'Biaya Bensin', 'Expense', 'Debit'],
            ['741', 'Beban Bunga', 'Expense', 'Debit']
        ];
        foreach ($accounts as [$code, $name, $type, $normal]) Account::firstOrCreate(['code' => $code], ['name' => $name, 'type' => $type, 'normal_balance' => $normal, 'business_name' => $owner->business_name, 'user_id' => $owner->id]);
    }
}
