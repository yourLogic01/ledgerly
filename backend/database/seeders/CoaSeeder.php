<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\CoaCategory;
use Illuminate\Database\Seeder;

class CoaSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Salary' => 'income',
            'Other Income' => 'income',
            'Family Expense' => 'expense',
            'Transport Expense' => 'expense',
            'Meal Expense' => 'expense',
        ];

        foreach ($categories as $name => $type) {
            CoaCategory::updateOrCreate(['name' => $name], ['type' => $type]);
        }

        $categoryIds = CoaCategory::pluck('id', 'name');

        // Kode 4xx = pendapatan, 6xx = beban, mengikuti daftar COA di soal.
        $accounts = [
            ['401', 'Gaji Karyawan', 'Salary'],
            ['402', 'Gaji Ketua MPR', 'Salary'],
            ['403', 'Profit Trading', 'Other Income'],
            ['601', 'Biaya Sekolah', 'Family Expense'],
            ['602', 'Bensin', 'Transport Expense'],
            ['603', 'Parkir', 'Transport Expense'],
            ['604', 'Makan Siang', 'Meal Expense'],
            ['605', 'Makanan Pokok Bulanan', 'Meal Expense'],
        ];

        foreach ($accounts as [$code, $name, $category]) {
            ChartOfAccount::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'coa_category_id' => $categoryIds[$category]],
            );
        }
    }
}
