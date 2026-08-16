<?php

namespace App\Http\Controllers\Api;

use App\Exports\ProfitLossExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ProfitLossRequest;
use App\Services\ProfitLossReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

// Dokumentasi OpenAPI: App\OpenApi\Paths\ReportPaths
class ReportController extends Controller
{
    public function profitLoss(ProfitLossRequest $request, ProfitLossReportService $service): JsonResponse
    {
        return response()->json([
            'message' => 'Laporan Profit/Loss berhasil dibuat.',
            'data' => $service->build(
                $request->validated('start_month'),
                $request->validated('end_month'),
            ),
        ]);
    }

    public function profitLossExcel(ProfitLossRequest $request, ProfitLossReportService $service): BinaryFileResponse
    {
        $report = $service->build(
            $request->validated('start_month'),
            $request->validated('end_month'),
        );

        return Excel::download(new ProfitLossExport($report), $this->filename($report, 'xlsx'));
    }

    public function profitLossPdf(ProfitLossRequest $request, ProfitLossReportService $service): Response
    {
        $report = $service->build(
            $request->validated('start_month'),
            $request->validated('end_month'),
        );

        // Landscape: portrait terpotong begitu periodenya lebih dari empat bulan.
        return Pdf::loadView('exports.profit-loss-pdf', ['report' => $report])
            ->setPaper('a4', 'landscape')
            ->download($this->filename($report, 'pdf'));
    }

    private function filename(array $report, string $extension): string
    {
        return "profit-loss-{$report['start_month']}-sd-{$report['end_month']}.{$extension}";
    }
}
