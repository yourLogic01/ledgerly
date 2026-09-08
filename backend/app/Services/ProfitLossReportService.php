<?php

namespace App\Services;

use App\Models\CoaCategory;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProfitLossReportService
{
    public function build(string $startMonth, string $endMonth): array
    {
        $start = CarbonImmutable::createFromFormat('Y-m', $startMonth)->startOfMonth();
        $end = CarbonImmutable::createFromFormat('Y-m', $endMonth)->startOfMonth()->endOfMonth();

        $periods = $this->periods($start, $end);
        $totals = $this->groupedTotals($start, $end);
        $sections = [];

        foreach (['income', 'expense'] as $type) {
            $rows = [];

            foreach ($this->categories($type, $start, $end) as $category) {
                $amounts = [];

                foreach ($periods as $period) {
                    $amounts[$period] = $this->amountFor($totals, $category->id, $period, $type);
                }

                $rows[] = [
                    'category_id' => $category->id,
                    'category' => $category->name,
                    'amounts' => $amounts,
                    'total' => array_sum($amounts),
                ];
            }

            $sections[$type] = [
                'rows' => $rows,
                'total' => $this->sumRows($rows, $periods),
            ];
        }

        $netIncome = [];

        foreach ($periods as $period) {
            $netIncome[$period] = $sections['income']['total']['amounts'][$period]
                - $sections['expense']['total']['amounts'][$period];
        }

        return [
            'start_month' => $startMonth,
            'end_month' => $endMonth,
            'periods' => $periods,
            'sections' => $sections,
            'net_income' => [
                'amounts' => $netIncome,
                'total' => array_sum($netIncome),
            ],
        ];
    }

    /** @return list<string> daftar bulan 'YYYY-MM' dari start sampai end */
    private function periods(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $periods = [];
        $cursor = $start;

        while ($cursor->lessThanOrEqualTo($end)) {
            $periods[] = $cursor->format('Y-m');
            $cursor = $cursor->addMonth();
        }

        return $periods;
    }

    private function categories(string $type, CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        return CoaCategory::query()
            ->where('type', $type)
            ->whereExists(function ($query) use ($start, $end) {
                $query->select(DB::raw(1))
                    ->from('transactions as t')
                    ->join('chart_of_accounts as a', 'a.id', '=', 't.coa_id')
                    ->whereColumn('a.coa_category_id', 'coa_categories.id')
                    ->whereNull('t.deleted_at')
                    ->whereNull('a.deleted_at')
                    ->whereBetween('t.transaction_date', [$start->toDateString(), $end->toDateString()]);
            })
            ->orderBy('id')
            ->get();
    }

    /** Satu query untuk seluruh laporan: total debit & credit per kategori per bulan. */
    private function groupedTotals(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $rows = DB::table('transactions as t')
            ->join('chart_of_accounts as a', 'a.id', '=', 't.coa_id')
            ->join('coa_categories as c', 'c.id', '=', 'a.coa_category_id')
            ->whereNull('t.deleted_at')
            ->whereNull('a.deleted_at')
            ->whereNull('c.deleted_at')
            ->whereBetween('t.transaction_date', [$start->toDateString(), $end->toDateString()])
            ->groupByRaw("c.id, to_char(t.transaction_date, 'YYYY-MM')")
            ->selectRaw("c.id as category_id, to_char(t.transaction_date, 'YYYY-MM') as period, sum(t.debit) as debit, sum(t.credit) as credit")
            ->get();

        $map = [];

        foreach ($rows as $row) {
            // SUM() atas kolom numeric kembali sebagai string di PostgreSQL;
            // tanpa cast, JSON-nya berisi teks dan chart menerima string.
            $map[$row->category_id][$row->period] = [
                'debit' => (float) $row->debit,
                'credit' => (float) $row->credit,
            ];
        }

        return $map;
    }

    private function amountFor(array $totals, int $categoryId, string $period, string $type): float
    {
        $bucket = $totals[$categoryId][$period] ?? ['debit' => 0.0, 'credit' => 0.0];

        return $type === 'income'
            ? $bucket['credit'] - $bucket['debit']
            : $bucket['debit'] - $bucket['credit'];
    }


    private function sumRows(array $rows, array $periods): array
    {
        $amounts = array_fill_keys($periods, 0.0);

        foreach ($rows as $row) {
            foreach ($periods as $period) {
                $amounts[$period] += $row['amounts'][$period];
            }
        }

        return [
            'amounts' => $amounts,
            'total' => array_sum($amounts),
        ];
    }
}
