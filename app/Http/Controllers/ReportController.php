<?php

namespace App\Http\Controllers;

use App\Exports\StockReportExport;
use App\Services\ActivityLogService;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Menampilkan laporan stok dan transaksi.
     */
    public function index(Request $request): View
    {
        $filters = $this->reportService->validateFilters($this->filterInput($request));

        $report = $this->reportService->getStockReport($filters);

        $categories = $this->reportService->getCategories();

        return view('reports.index', $report + compact('categories'));
    }

    /**
     * Mengekspor laporan transaksi ke Excel.
     */
    public function exportExcel(Request $request)
    {
        $filters = $this->reportService->validateFilters($this->filterInput($request));

        $fileName = 'laporan-stok-' . now()->format('Y-m-d-His') . '.xlsx';

        ActivityLogService::log(
            'Mengekspor laporan',
            'Mengekspor laporan stok ke Excel',
            'Laporan'
        );

        return Excel::download(
            new StockReportExport($this->reportService->getExportQuery($filters)),
            $fileName
        );
    }

    /**
     * Mengekspor laporan transaksi ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $filters = $this->reportService->validateFilters($this->filterInput($request));

        $report = $this->reportService->getStockReport($filters);

        $pdf = Pdf::loadView('reports.pdf', $report)
            ->setPaper('a4', 'landscape');

        $fileName = 'laporan-stok-' . now()->format('Y-m-d-His') . '.pdf';

        ActivityLogService::log(
            'Mengekspor laporan',
            'Mengekspor laporan stok ke PDF',
            'Laporan'
        );

        return $pdf->download($fileName);
    }

    /**
     * Menampilkan laporan aktivitas pengguna (hanya Admin).
     */
    public function activityReport(Request $request): View
    {
        $report = $this->reportService->getActivityReport(
            $request->only(['start_date', 'end_date', 'user_id'])
        );

        return view('reports.activity', $report);
    }

    /**
     * Mengambil input filter laporan.
     */
    protected function filterInput(Request $request): array
    {
        return array_filter(
            $request->only(['start_date', 'end_date', 'type', 'category_id']),
            fn ($value) => $value !== null && $value !== ''
        );
    }
}
