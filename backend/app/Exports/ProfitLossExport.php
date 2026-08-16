<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProfitLossExport implements FromView, ShouldAutoSize
{
    public function __construct(private array $report)
    {
    }

    public function view(): View
    {
        return view('exports.profit-loss', ['report' => $this->report]);
    }
}
