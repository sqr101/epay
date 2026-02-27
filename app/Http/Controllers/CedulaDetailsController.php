<?php
namespace App\Http\Controllers;

use App\Models\CedulaDetails;
use Illuminate\Http\Request;

class CedulaDetailsController extends Controller
{
    public function fetch(Request $request)
    {
        $request->validate([
            'ctc_number'                 => ['nullable', 'string'],
            'merchant_reference_number'  => ['nullable', 'string'],
            'payment_id'                 => ['nullable', 'integer'],
            'transaction_no'             => ['nullable', 'string'],
            'taxpayer_type'              => ['nullable', 'string'], // added validation
            'is_posted'                  => ['nullable'], // accept 0/1, '0'/'1', true/false
        ]);

        $query = CedulaDetails::query();

        // Apply filters if provided
        if ($request->filled('ctc_number')) {
            $query->where('ctc_number', $request->string('ctc_number'));
        }
        if ($request->filled('merchant_reference_number')) {
            $query->where('merchant_reference_number', $request->string('merchant_reference_number'));
        }
        if ($request->filled('payment_id')) {
            $query->where('payment_id', $request->integer('payment_id'));
        }
        if ($request->filled('transaction_no')) {
            $query->where('transaction_no', $request->string('transaction_no'));
        }
        if ($request->filled('taxpayer_type')) {
            $query->where('taxpayer_type', $request->string('taxpayer_type')); // added filter
        }
        if ($request->filled('is_posted')) {
            // Normalize is_posted to 0/1
            $isPosted = filter_var($request->input('is_posted'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            // If null (e.g., invalid string), try integer fallback
            if (is_null($isPosted)) {
                $isPosted = (int) $request->input('is_posted') === 1;
            }

            $query->where('is_posted', $isPosted ? 1 : 0);
        }

        // ✅ Sort latest first: primary by updated_at, secondary by transaction_date_time
        $query->orderByDesc('updated_at')
              ->orderByDesc('transaction_date_time');

        /**
         * If is_posted OR taxpayer_type filter is present → return ARRAY of matches
         * (regardless of other filters)
         */
        if ($request->filled('is_posted') || $request->filled('taxpayer_type')) {
            $rows = $query->get();
            $items = $rows->map(fn($row) => $this->mapRow($row));

            return response()->json([
                'data' => $items,
                'meta' => [
                    'total' => $rows->count(),
                ],
            ]);
        }

        /**
         * If identifier filters exist (without is_posted/taxpayer_type) → return SINGLE record (first match)
         * (ordering above ensures the "latest" match is chosen)
         */
        if (
            $request->filled('ctc_number') ||
            $request->filled('merchant_reference_number') ||
            $request->filled('payment_id') ||
            $request->filled('transaction_no')
            // taxpayer_type intentionally excluded so it returns array
        ) {
            $row = $query->first();

            if (!$row) {
                return response()->json(['message' => 'Cedula record not found.'], 404);
            }

            $data = $this->mapRow($row);

            return response()->json($data);
        }

        /**
         * No filters → return ALL records as ARRAY (latest first)
         */
        $rows = $query->get();
        $items = $rows->map(fn($row) => $this->mapRow($row));

        return response()->json([
            'data' => $items,
            'meta' => [
                'total' => $rows->count(),
            ],
        ]);
    }

    /**
     * Normalize a model row to the required JSON shape.
     */
    private function mapRow(CedulaDetails $row): array
    {
        return [
            'payment_details_id'                         => $row->payment_details_id,
            'ctc_number'                                 => $row->ctc_number,
            'merchant_reference_number'                  => $row->merchant_reference_number,
            'taxpayer_type'                              => $row->taxpayer_type,
            'surname'                                    => $row->surname,
            'first_name'                                 => $row->first_name,
            'middle_name'                                => $row->middle_name,
            'company_full_name'                          => $row->company_full_name,
            'principal_place_of_business_address'        => $row->principal_place_of_business_address,
            'nature_of_business'                         => $row->nature_of_business,
            'place_of_incorporation'                     => $row->place_of_incorporation,
            'date_of_registration_incorporation'         => optional($row->date_of_registration_incorporation)->format('Y-m-d'),
            'kind_of_organization'                       => $row->kind_of_organization,
            'tin'                                        => $row->tin,
            'address'                                    => $row->address,
            'sex'                                        => $row->sex,
            'date_of_birth'                              => optional($row->date_of_birth)->format('Y-m-d'),
            'place_of_issue'                             => $row->place_of_issue,
            'date_issue'                                 => optional($row->date_issue)->format('Y-m-d'),
            'basic_community_tax'                        => $row->basic_community_tax,
            'additional_community_tax'                   => $row->additional_community_tax,
            'gross_receipts_or_earnings'                 => $row->gross_receipts_or_earnings,
            'mode_of_payment'                            => $row->mode_of_payment,
            'transaction_no'                             => $row->transaction_no,
            'transaction_date_time'                      => optional($row->transaction_date_time)->toDateTimeString(),
            'location'                                   => $row->location,
            'location_code'                              => $row->location_code,
            'is_posted'                                  => (int) $row->is_posted, // ensure consistent 0/1
            'updated_at'                                 => optional($row->updated_at)->toDateTimeString(),
        ];
    }
}