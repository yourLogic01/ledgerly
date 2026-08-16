<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Angkanya disusun agar laporan Profit/Loss cocok dengan tabel contoh di soal:
     *
     *              2022-01      2022-02      2022-03
     * Total Income  17.500.000   18.000.000   15.500.000
     * Total Expense    850.000    4.050.000    4.900.000
     * Net Income    16.650.000   13.950.000   10.600.000
     */
    public function run(): void
    {
        // Agar seeder aman dijalankan berulang kali.
        Transaction::query()->forceDelete();

        $coaIds = ChartOfAccount::pluck('id', 'code');

        // [tanggal, kode COA, deskripsi, debit, credit]
        $rows = [
            // Januari 2022
            ['2022-01-01', '401', 'Gaji Di Perusahaan A', 0, 5_000_000],
            ['2022-01-02', '402', 'Gaji Ketum', 0, 7_000_000],
            ['2022-01-05', '403', 'Profit trading Januari', 0, 5_500_000],
            ['2022-01-10', '601', 'SPP sekolah anak', 500_000, 0],
            ['2022-01-10', '602', 'Bensin anak', 175_000, 0],
            ['2022-01-12', '603', 'Parkir kantor', 25_000, 0],
            ['2022-01-15', '604', 'Makan siang kantor', 100_000, 0],
            ['2022-01-20', '605', 'Belanja bulanan', 50_000, 0],

            // Februari 2022
            ['2022-02-01', '401', 'Gaji Di Perusahaan A', 0, 5_000_000],
            ['2022-02-02', '402', 'Gaji Ketum', 0, 7_000_000],
            ['2022-02-05', '403', 'Profit trading Februari', 0, 6_000_000],
            ['2022-02-08', '601', 'Uang gedung sekolah', 3_500_000, 0],
            ['2022-02-11', '602', 'Bensin anak', 200_000, 0],
            ['2022-02-14', '603', 'Parkir mall', 50_000, 0],
            ['2022-02-16', '604', 'Makan siang kantor', 200_000, 0],
            ['2022-02-21', '605', 'Belanja bulanan', 100_000, 0],

            // Maret 2022
            ['2022-03-01', '401', 'Gaji Di Perusahaan A', 0, 5_000_000],
            ['2022-03-02', '402', 'Gaji Ketum', 0, 7_000_000],
            ['2022-03-06', '403', 'Profit trading Maret', 0, 3_500_000],
            ['2022-03-09', '601', 'Buku dan seragam sekolah', 4_500_000, 0],
            ['2022-03-12', '602', 'Bensin anak', 175_000, 0],
            ['2022-03-13', '603', 'Parkir kantor', 50_000, 0],
            ['2022-03-18', '604', 'Makan siang kantor', 125_000, 0],
            ['2022-03-22', '605', 'Belanja bulanan', 50_000, 0],
        ];

        foreach ($rows as [$date, $code, $description, $debit, $credit]) {
            Transaction::create([
                'transaction_date' => $date,
                'coa_id' => $coaIds[$code],
                'description' => $description,
                'debit' => $debit,
                'credit' => $credit,
            ]);
        }
    }
}
