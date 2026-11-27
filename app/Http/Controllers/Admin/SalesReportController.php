<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SalesReportRequest;
use App\Services\SalesReportService;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportController extends Controller
{
    public function index(SalesReportRequest $request, SalesReportService $reports): Response
    {
        $filters = $reports->filters($request->validated());
        $query = $reports->query($filters);

        return Inertia::render('admin/reports/Sales', [
            'orders' => (clone $query)->with(['customer:id,name,email', 'payment:id,order_id,status,provider'])
                ->withSum('items', 'quantity')->latest()->paginate(15)->withQueryString()->through(fn ($order) => $reports->present($order)),
            'summary' => $reports->summary($query), 'topProducts' => $reports->topProducts($query), 'filters' => $filters,
            'statusOptions' => array_column(OrderStatus::cases(), 'value'),
            'paymentStatusOptions' => array_column(PaymentStatus::cases(), 'value'),
        ]);
    }

    public function export(SalesReportRequest $request, SalesReportService $reports): StreamedResponse
    {
        return $reports->export($reports->query($reports->filters($request->validated())));
    }

    public function template(SalesReportService $reports): StreamedResponse
    {
        return $reports->export();
    }
}
