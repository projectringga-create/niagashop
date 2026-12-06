<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SalesReportController extends Controller
{
    private const MAX_PDF_TRANSACTIONS = 500;

    public function index(Request $request)
    {
        $this->authorizeReport($request);

        $filters = $this->filters($request);

        $data = DB::transaction(function () use ($filters) {
            $summary = $this->summary($filters);

            $sales = $this->salesQuery($filters)
                ->paginate(15)
                ->appends($filters);

            return compact('summary', 'sales');
        });

        return response()->view('reports.sales.index', [
            ...$data,
            ...$filters,
            'money' => $this->moneyFormatter(),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function pdf(Request $request)
    {
        $this->authorizeReport($request);

        $filters = $this->filters($request);

        $data = DB::transaction(function () use ($filters) {
            $summary = $this->summary($filters);

            if (
                $summary['transaction_count'] >
                self::MAX_PDF_TRANSACTIONS
            ) {
                throw ValidationException::withMessages([
                    'report' => 'Laporan PDF maksimal 500 transaksi. Persempit periode tanggal.',
                ])->redirectTo(
                    route('reports.sales.index', $filters)
                );
            }

            $sales = $this->salesQuery($filters)->get();

            return compact('summary', 'sales');
        });

        $printedBy = $request->user()->name;
        $printedAt = now('Asia/Jakarta')->format('d/m/Y H:i');

        $filename = 'NiagaShop-Laporan-Penjualan-' .
            $filters['start_date'] . '-' .
            $filters['end_date'] . '.pdf';

        $pdf = Pdf::loadView('reports.sales.pdf', [
            ...$data,
            ...$filters,
            'printedBy' => $printedBy,
            'printedAt' => $printedAt,
            'money' => $this->moneyFormatter(),
        ])->setPaper('a4', 'landscape')
            ->setOption([
                'isRemoteEnabled' => false,
                'isPhpEnabled' => false,
                'isJavascriptEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
            ]);

        $response = $pdf->stream($filename);

        Log::info('Laporan penjualan PDF berhasil dibuat.', [
            'actor_id' => $request->user()->id,
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
            'transaction_count' =>
                $data['summary']['transaction_count'],
        ]);

        $response->headers->set(
            'Cache-Control',
            'private, no-store'
        );

        return $response;
    }

    private function authorizeReport(Request $request): void
    {
        abort_unless(
            $request->user()->hasAnyRole([
                'administrator',
                'pegawai',
            ]),
            403
        );

        Gate::authorize('view transactions');
    }

    private function filters(Request $request): array
    {
        $today = now('Asia/Jakarta');

        $input = [
            'start_date' => $request->query(
                'start_date',
                $today->copy()->startOfMonth()->toDateString()
            ),
            'end_date' => $request->query(
                'end_date',
                $today->toDateString()
            ),
        ];

        $validator = Validator::make($input, [
            'start_date' => [
                'required',
                'date_format:Y-m-d',
            ],
            'end_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ], [
            'start_date.required' =>
                'Tanggal awal wajib diisi.',
            'end_date.required' =>
                'Tanggal akhir wajib diisi.',
            'start_date.date_format' =>
                'Format tanggal awal tidak valid.',
            'end_date.date_format' =>
                'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' =>
                'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('reports.sales.index'));
        }

        return $validator->validated();
    }

    private function salesQuery(array $filters)
    {
        return Sale::query()
            ->with([
                'directPayment',
                'order.payment',
            ])
            ->withSum('details as total_quantity', 'quantity')
            ->whereBetween('sale_date', [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->orderByDesc('sale_date')
            ->orderByDesc('id');
    }

    private function summary(array $filters): array
    {
        $sales = DB::table('sales')
            ->whereBetween('sale_date', [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->selectRaw(
                'COUNT(*) as transaction_count,
                COALESCE(SUM(total_amount), 0) as total_revenue'
            )
            ->first();

        $details = DB::table('sale_details')
            ->join(
                'sales',
                'sale_details.sale_id',
                '=',
                'sales.id'
            )
            ->whereBetween('sales.sale_date', [
                $filters['start_date'],
                $filters['end_date'],
            ])
            ->selectRaw(
                'COALESCE(SUM(sale_details.quantity), 0)
                    as total_quantity,
                COALESCE(SUM(
                    sale_details.quantity *
                    sale_details.purchase_price
                ), 0) as estimated_cost,
                COALESCE(SUM(
                    sale_details.subtotal -
                    sale_details.quantity *
                    sale_details.purchase_price
                ), 0) as estimated_profit'
            )
            ->first();

        return [
            'transaction_count' =>
                (int) $sales->transaction_count,

            'total_revenue' =>
                (string) $sales->total_revenue,

            'total_quantity' =>
                (int) $details->total_quantity,

            'estimated_cost' =>
                (string) $details->estimated_cost,

            'estimated_profit' =>
                (string) $details->estimated_profit,
        ];
    }

    private function moneyFormatter(): \Closure
    {
        return static function ($amount): string {
            $value = (string) $amount;

            $negative = str_starts_with($value, '-');

            $parts = explode(
                '.',
                ltrim($value, '-'),
                2
            );

            $whole = preg_replace(
                '/\B(?=(\d{3})+(?!\d))/',
                '.',
                $parts[0]
            );

            $fraction = str_pad(
                substr($parts[1] ?? '', 0, 2),
                2,
                '0'
            );

            return ($negative ? '-Rp ' : 'Rp ') .
                $whole . ',' . $fraction;
        };
    }
}
