<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Services\Ecedula\ECedulaPosting;

class SyncCedulaDetailsToEtracs extends Command
{
    protected ECedulaPosting $ectcService;

    public function __construct(ECedulaPosting $ectcService)
    {
        parent::__construct();
        $this->ectcService = $ectcService;
    }

    protected $signature = 'cedulaDetails:sync 
        {--dry-run : Simulate without calling the external API}
        {--save-report : Save a JSON report to storage/logs}
        {--report-path= : Custom output path (relative defaults to storage/logs)}';


    protected $description = 'Syncing of cedula_details record to eTRACS (eGAPS).';
    protected string $sourceTable = 'cedula_details';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $this->info('Calling external API per cedula_details record');
        $this->line("Source: {$this->sourceTable}");
        $this->line('Mode: ' . ($dryRun ? 'DRY-RUN (no API calls)' : 'LIVE (perform API calls)'));
        $this->newLine();

        $baseQuery = DB::table($this->sourceTable)
            ->where('is_posted', false)
            ->orderBy('id');

        $estimatedTotal = (clone $baseQuery)->count();
        if ($estimatedTotal === 0) {
            $this->warn('No rows to process.');
            return Command::SUCCESS;
        }
        $this->info("Rows to process: {$estimatedTotal}");

        $processed = 0;
        $successes = 0;
        $failures  = [];
        $synced    = [];

        $bar = $this->output->createProgressBar($estimatedTotal);
        $bar->start();

        foreach ($baseQuery->cursor() as $row) {
            $processed++;

            $payload = $this->buildApiPayloadFromRow($row);

            if ($dryRun) {
                $successes++;
                $synced[] = [
                    'payment_details_id'        => $payload['payment_details_id'],
                    'merchant_reference_number' => $payload['merchant_reference_number'],
                    'ctc_number'                => $payload['ctc_number'],
                ];
                $bar->advance();
                continue;
            }

            $string = $payload['ctc_number'];
            $counter = (int)substr($string, -8);


            $apiPayload = [
                'merchant_type' => 2,
                'etracs_ref_no' => Str::replaceFirst("BP-", "", $payload['merchant_reference_number']),
                'ectc_no'       => $counter,
                'ectc_date'     => Carbon::parse($payload['transaction_date_time'])->format('m/d/y'),
            ];


            try {
                $result = $this->ectcService->postEctc($apiPayload, $payload['payment_details_id']);

                // Success only if status === 200
                $ok = false;
                if (is_array($result) && isset($result['status'])) {
                    $ok = ((int)$result['status'] === 200);
                } elseif (is_object($result) && isset($result->status)) {
                    $ok = ((int)$result->status === 200);
                }

                if ($ok) {
                    $successes++;
                    $synced[] = [
                        'payment_details_id'        => $payload['payment_details_id'],
                        'merchant_reference_number' => $payload['merchant_reference_number'],
                        'ctc_number'                => $payload['ctc_number'],
                    ];

                    DB::table($this->sourceTable)
                        ->where('id', $row->id)
                        ->update([
                            'is_posted'  => true,
                        ]);
                } else {
                    $failures[] = [
                        'payment_details_id'        => $payload['payment_details_id'],
                        'merchant_reference_number' => $payload['merchant_reference_number'],
                        'ctc_number'                => $payload['ctc_number'],
                        'message'                   => 'External API returned non-200 status',
                        'response'                  => $this->stringifyForReport($result),
                    ];
                }
            } catch (\Throwable $e) {
                $failures[] = [
                    'payment_details_id'        => $payload['payment_details_id'],
                    'merchant_reference_number' => $payload['merchant_reference_number'],
                    'ctc_number'                => $payload['ctc_number'],
                    'error'                     => $e->getMessage(),
                ];
            }


            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Processed: {$processed}");
        $this->info("Successful calls: {$successes}");
        $this->info("Failures: " . count($failures));

        
        if (!empty($failures)) {
            $this->warn("API call failures: " . count($failures));
            // foreach ($failures as $f) {
            //     $this->line(' - ' . json_encode($f));
            // }
        }

       
        if ((bool) $this->option('save-report')) {
            $now = now();

            // Default to storage/logs
            $defaultFilename = 'cedula_details_sync_report-' . $now->format('Ymd-His') . '.json';
            $customPath      = $this->option('report-path');

            $logsDir   = storage_path('logs');
            $finalPath = $customPath
                ? (preg_match('#^([A-Za-z]:\\\\|/|\\\\)#', $customPath) // absolute (Windows or Unix)
                    ? $customPath
                    : rtrim($logsDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($customPath, '/\\'))
                : rtrim($logsDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $defaultFilename;

          
            $report = [
                'meta' => [
                    'timestamp'    => $now->toDateTimeString(),
                    'dry_run'      => (bool) $this->option('dry-run'),
                    'source_table' => $this->sourceTable,
                    'service'      => 'ECedulaPosting::postEctc',
                ],
                'counts' => [
                    'estimated_source_rows' => $estimatedTotal,
                    'processed'             => $processed,
                    'successes'             => $successes,
                    'failures'              => count($failures),
                ],
                // Details (can be large)
                'synced_summary' => $synced,
                'failures'       => $failures,
            ];

            try {
                File::ensureDirectoryExists(dirname($finalPath));
                File::put($finalPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

                $this->info("Report saved: {$finalPath}");
                Log::info('Cedula details sync report generated', ['path' => $finalPath]);
            } catch (\Throwable $e) {
                $this->error('Failed to save report: ' . $e->getMessage());
                Log::error('Failed to save cedula details sync report', [
                    'path'  => $finalPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return Command::SUCCESS;
    }

    protected function buildApiPayloadFromRow(object $row): array
    {
        $toDecimal = function ($v): float {
            return is_numeric($v) ? round((float) $v, 2) : 0.00;
        };
        $toDate = function ($v): ?string {
            if (empty($v)) return null;
            try {
                return Carbon::parse($v)->toDateString();
            } catch (\Throwable) {
                return null;
            }
        };
        $toDateTime = function ($v): ?string {
            if (empty($v)) return null;
            try {
                return Carbon::parse($v)->format('Y-m-d H:i:s');
            } catch (\Throwable) {
                return null;
            }
        };
        $toInt = function ($v): ?int {
            return is_numeric($v) ? (int) $v : null;
        };

        return [
            // Identifiers
            'payment_details_id'        => (int) $row->payment_details_id,
            'ctc_number'                => (string) $row->ctc_number,
            'merchant_reference_number' => (string) $row->merchant_reference_number,

            // Person/company info
            'taxpayer_type'             => $row->taxpayer_type,
            'surname'                   => $row->surname,
            'first_name'                => $row->first_name,
            'middle_name'               => $row->middle_name,
            'company_full_name'         => $row->company_full_name,
            'principal_place_of_business_address' => $row->principal_place_of_business_address,
            'nature_of_business'        => $row->nature_of_business,
            'place_of_incorporation'    => $row->place_of_incorporation,
            'date_of_registration_incorporation' => $toDate($row->date_of_registration_incorporation),
            'kind_of_organization'      => $row->kind_of_organization,
            'tin'                       => $row->tin,
            'address'                   => $row->address,
            'sex'                       => $row->sex,
            'date_of_birth'             => $toDate($row->date_of_birth),

            // Issuance details
            'place_of_issue'            => $row->place_of_issue,
            'date_issue'                => $toDate($row->date_issue),

            // Financials
            'basic_community_tax'       => $toDecimal($row->basic_community_tax),
            'additional_community_tax'  => $toDecimal($row->additional_community_tax),
            'gross_receipts_or_earnings' => $toDecimal($row->gross_receipts_or_earnings),

            // Payment / transaction meta
            'mode_of_payment'           => $row->mode_of_payment,
            'transaction_no'            => $row->transaction_no,
            'transaction_date_time'     => $toDateTime($row->transaction_date_time),

            // Location
            'location'                  => $row->location,
            'location_code'             => $toInt($row->location_code),
        ];
    }

    protected function stringifyForReport($result): string
    {
        if (is_null($result)) return 'null';
        if (is_scalar($result)) return (string) $result;
        try {
            $json = json_encode($result, JSON_UNESCAPED_SLASHES);
            if ($json !== false && $json !== null) {
                return $json;
            }
        } catch (\Throwable) {
            // fall through
        }
        return 'unserializable_response_type=' . gettype($result);
    }
}
