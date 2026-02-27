<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\PaymentDetails;
use Carbon\Carbon;

class ReportController extends Controller
{

    public function reportDailyCollection(Request $request)
    {
        $startInput = $request->input('start_date');
        $endInput   = $request->input('end_date');

        $query = PaymentDetails::with('natureCollections');

        if ($startInput || $endInput) {
            // If only one is provided, use it for both
            $start = Carbon::parse($startInput ?? $endInput)->startOfDay();
            $end   = Carbon::parse($endInput   ?? $startInput)->endOfDay();

            // Swap if reversed
            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }

            // Apply date range filter (inclusive)
            $query->whereBetween('transaction_date', [$start, $end]);
        }
        // If neither start nor end is provided, no whereBetween is applied → returns all

        $paymentDetails = $query->get();

        $pdfType = 'pdf.reportDailyCollection';
        $totalAmount = (clone $query)->sum('amount');
        $pdf = Pdf::loadView($pdfType, [
            'paymentDetails' => $paymentDetails,
            'totalAmount'    => $totalAmount,
        ])
            ->setPaper('folio', 'landscape');

        // return $paymentDetails;
        return $pdf->download('daily-collection.pdf');
    }
}