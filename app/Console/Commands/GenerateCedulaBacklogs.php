<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\UploadedFiles;
use App\Helpers\NameFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Services\Ecedula\ECedulaDataGetter;
use App\Helpers\ApplicationTypeCounterHelper;

class GenerateCedulaBacklogs extends Command
{
    private const SKIP_MERCHANT_REFS = ['2601210588', '2601210590', '2601210596'];

    private function shouldSkipMrnLike(string $mrn): bool
    {
        foreach (self::SKIP_MERCHANT_REFS as $pattern) {
            // Behaves like SQL: WHERE mrn LIKE '%pattern%'
            if (Str::contains($mrn, (string) $pattern)) {
                return true;
            }
        }
        return false;
    }

    protected ECedulaDataGetter $cedulaDataGetter;

    public function __construct(ECedulaDataGetter $cedulaDataGetter)
    {
        parent::__construct();
        $this->cedulaDataGetter = $cedulaDataGetter;
    }

    protected $signature = 'cedulaBacklog:generate 
    {--dry-run : Simulate without writing}
    {--save-report : Save a JSON report to storage/logs}
    {--report-path= : Custom output path (relative to defaults to storage/logs)}';

    protected $description = 'Generate cedula details backlogs from payment_details table';

    protected string $sourceTable      = 'payment_details';
    protected string $targetTable      = 'cedula_details';
    protected string $targetUniqueKey  = 'payment_details_id';

    public function handle()
    {
        $dryRun = (bool) $this->option('dry-run');

        $this->info('Backlog generation');
        $this->line("Source: {$this->sourceTable}");
        $this->line("Target: {$this->targetTable}");
        $this->line("Mode: " . ($dryRun ? 'DRY-RUN (no writes)' : 'WRITE'));
        $this->newLine();

        $query = DB::table($this->sourceTable)
            ->where('with_ctc', 0)
            ->orderBy('id');

        $estimatedTotal = (clone $query)->count();
        $this->info("Estimated source rows: {$estimatedTotal}");

        $processed     = 0;
        $affectedTotal = 0;
        $failures      = [];

        $bar = $this->output->createProgressBar($estimatedTotal);
        $bar->start();

        $rows     = $query->get();
        $payload  = [];
        $payloadIds = [];
        $sourceIds = [];
        $skipped  = [];

        foreach ($rows as $row) {
            $processed++;
            $sourceIds[] = $row->id;

            // Use the global class constant to skip specific MRNs
            $mrn = (string) $row->merchant_reference_number;
            if ($this->shouldSkipMrnLike($mrn)) {
                $skipped[] = [
                    'id'     => $row->id,
                    'reason' => "Skipped due to merchant_reference_number LIKE pattern: {$mrn}",
                ];
                $bar->advance();
                continue;
            }


            try {
                $response = $this->cedulaDataGetter->getCedulaDetails($row->merchant_reference_number);
            } catch (\Throwable $e) {
                // classify as failure (exception)
                $failures[] = ['id' => $row->id, 'error' => $e->getMessage()];
                $bar->advance();
                continue;
            }

            // Validate shape: must be array and contain 'data'
            if (!is_array($response) || !array_key_exists('data', $response) || empty($response['data'])) {
                // classify as failure (bad response format)
                $failures[] = ['id' => $row->id, 'error' => 'API returned no data'];
                $bar->advance();
                continue;
            }

            // Work with the 'data' sub-array
            $data = $response['data'];

            // ---- EARLY GUARD: skip when either tax is zero ----
            $basicTax      = $this->toDecimal(Arr::get($data, 'basic_community_tax', $row->basic_community_tax ?? 0.00));
            $additionalTax = $this->toDecimal(Arr::get($data, 'additional_community_tax', $row->additional_community_tax ?? 0.00));

            if ($basicTax == 0.00 && $additionalTax == 0.00) {
                // classify as skipped 
                $skipped[] = [
                    'id'     => $row->id,
                    'reason' => "Skipped due to zero tax values (basic={$basicTax}, additional={$additionalTax})",
                ];
                $bar->advance();
                continue; // skip this record
            }

            // Determine application type id from taxpayer_type
            $taxpayerTypeRaw = Arr::get($data, 'taxpayer_type', $row->taxpayer_type ?? null);
            $taxpayerType    = $taxpayerTypeRaw ? strtoupper(trim($taxpayerTypeRaw)) : null;

            // Validate taxpayer type; skip when unknown
            if (!in_array($taxpayerType, ['INDIVIDUAL', 'CORPORATE'], true)) {
                // classify as skipped 
                $skipped[] = [
                    'id'     => $row->id,
                    'reason' => "Unknown taxpayer_type: " . ($taxpayerTypeRaw ?? 'NULL'),
                ];
                $bar->advance();
                continue;
            }

            // Map taxpayer type to application type id
            $applicationTypeId = $taxpayerType === 'INDIVIDUAL' ? 14 : 15;

            // Increment application type counter using helper
            $applicationType = ApplicationTypeCounterHelper::incrementCounter((int) $applicationTypeId);

            // Generate CTC number using the application type code + year + padded counter
            $year      = Carbon::now()->year;
            $ctcNumber = $applicationType->code . $year . str_pad($applicationType->counter, 8, '0', STR_PAD_LEFT);
            if ($taxpayerType === 'CORPORATE') {
                $filepath = "Payments/$row->id/";
                $filename = "corporateCedula.pdf";
                $type = "Cedula-Corporation";
                $pdfType = 'pdf.corporateCedula';
                $new_cedula = new UploadedFiles;
                $new_cedula->file_path = $filepath;
                $new_cedula->file_name = $filename;
                $new_cedula->payment_id = $row->id;
                $new_cedula->type = $type;
                $new_cedula->save();
                $data['ctc_number'] = $ctcNumber;
                $pdf = Pdf::loadView($pdfType, $data);
                $cedulaPath = [
                    'filePath' => $filepath,
                    'fileName' => $filename,
                ];
                Storage::put($filepath . $filename, $pdf->output());
            } else if ($taxpayerType === 'INDIVIDUAL') {
                $filepath = "Payments/$row->id/";
                $filename = "individualCedula.pdf";
                $type = "Cedula-Individual";
                $pdfType = 'pdf.individualCedula';

                $new_cedula = new UploadedFiles;
                $new_cedula->file_path = $filepath;
                $new_cedula->file_name = $filename;
                $new_cedula->payment_id = $row->id;
                $new_cedula->type = $type;
                $new_cedula->save();
                $data['ctc_number'] = $ctcNumber;
                $data['taxpayer_name'] = NameFormatter::formatTaxpayerName(Arr::get($data, 'taxpayer_name', $row->surname ?? null));
                $pdf = Pdf::loadView($pdfType, $data);
                $cedulaPath = [
                    'filePath' => $filepath,
                    'fileName' => $filename,
                ];
                Storage::put($filepath . $filename, $pdf->output());
            }
            // Build payload based on API 'data' with fallbacks to source row
            $payload[] = [
                'payment_details_id'        => $row->id,

                // Identifiers
                'ctc_number'                => $ctcNumber,
                'merchant_reference_number' => $row->merchant_reference_number,

                // Taxpayer / person/company info
                'taxpayer_type'             => $taxpayerTypeRaw,

                'surname'   => Arr::get($data, 'taxpayer_name.surname', $row->surname ?? null),
                'first_name' => Arr::get($data, 'taxpayer_name.first_name', $row->firstname ?? null),
                'middle_name' => Arr::get($data, 'taxpayer_name.middle_name', $row->middlename ?? null),

                'company_full_name'         => Arr::get($data, 'company_full_name', $row->company_full_name ?? null),
                'principal_place_of_business_address' => Arr::get($data, 'principal_place_of_business_address', $row->principal_place_of_business_address ?? null),
                'nature_of_business'        => Arr::get($data, 'nature_of_business', $row->nature_of_business ?? null),
                'place_of_incorporation'    => Arr::get($data, 'place_of_incorporation', $row->place_of_incorporation ?? null),
                'date_of_registration_incorporation' => $this->parseDate(
                    Arr::get($data, 'date_of_registration_incorporation', $row->date_of_registration_incorporation ?? null)
                ),
                'kind_of_organization'      => Arr::get($data, 'kind_of_organization', $row->kind_of_organization ?? null),
                'tin'                       => Arr::get($data, 'tin', $row->tin ?? null),
                'address'                   => Arr::get($data, 'address', $row->address ?? null),
                'sex'                       => Arr::get($data, 'sex', $row->sex ?? null),
                'date_of_birth'             => $this->parseDate(
                    Arr::get($data, 'date_of_birth', $row->date_of_birth ?? null)
                ),


                'place_of_issue'            => Arr::get($data, 'place_of_issue', $row->place_of_issue ?? null),
                'date_issue'                => $this->parseDate(
                    Arr::get($data, 'date_issue', $row->date_issue ?? null)
                ),


                'basic_community_tax'       => $basicTax,
                'additional_community_tax'  => $additionalTax,
                'gross_receipts_or_earnings' => $this->toDecimal(Arr::get($data, 'gross_receipts_or_earnings', $row->gross_receipts_or_earnings ?? 0.00)),


                'mode_of_payment'           => $row->mode_of_payment ?? Arr::get($data, 'mode_of_payment'),
                'transaction_no'            => $row->transaction_no ?? Arr::get($data, 'transaction_no'),
                'transaction_date_time'     => $this->parseDateTime(
                    Arr::get($data, 'transaction_date_time', $row->transaction_date_time ?? null)
                ),

                // Location
                'location'                  => $row->location ?? Arr::get($data, 'location'),
                'location_code'             => $row->location_code ?? Arr::get($data, 'location_code'),

                // Timestamps
                'created_at'                => now(),
                'updated_at'                => now(),
            ];
            $payloadIds[] = $row->id;

            $bar->advance();
        }

        if (empty($payload)) {
            $this->warn("No rows to process.");
            // show skipped & failures
            $this->newLine();
            if (!empty($skipped)) {
                $this->warn("Skipped records: " . count($skipped));
                foreach ($skipped as $s) {
                    $this->line(' - ' . json_encode($s));
                }
            }
            if (!empty($failures)) {
                $this->warn("API call failures: " . count($failures));
                foreach ($failures as $f) {
                    $this->line(' - ' . json_encode($f));
                }
            }
            return Command::SUCCESS;
        }

        // Estimate insert vs update (for logging)
        $existingKeys = DB::table($this->targetTable)
            ->whereIn($this->targetUniqueKey, $sourceIds)
            ->pluck($this->targetUniqueKey)
            ->all();

        $existingSet  = array_flip($existingKeys);
        $wouldInsert  = 0;
        $wouldUpdate  = 0;

        foreach ($payload as $p) {
            if (isset($existingSet[$p[$this->targetUniqueKey]])) $wouldUpdate++;
            else $wouldInsert++;
        }

        $this->newLine();
        $this->line("Plan: total=" . count($payload) . ", insert={$wouldInsert}, update={$wouldUpdate}");

        if ($dryRun) {
            $affectedTotal += count($payload);
            $this->info("DRY-RUN complete. No data written. Planned affected rows: {$affectedTotal}");
        } else {
            DB::transaction(function () use ($payload, &$affectedTotal, $payloadIds) {
                $affected = DB::table($this->targetTable)->upsert(
                    $payload,
                    [$this->targetUniqueKey], // payment_details_id
                    [
                        'ctc_number',
                        'merchant_reference_number',
                        'taxpayer_type',
                        'surname',
                        'first_name',
                        'middle_name',
                        'company_full_name',
                        'principal_place_of_business_address',
                        'nature_of_business',
                        'place_of_incorporation',
                        'date_of_registration_incorporation',
                        'kind_of_organization',
                        'tin',
                        'address',
                        'sex',
                        'date_of_birth',
                        'place_of_issue',
                        'date_issue',
                        'basic_community_tax',
                        'additional_community_tax',
                        'gross_receipts_or_earnings',
                        'mode_of_payment',
                        'transaction_no',
                        'transaction_date_time',
                        'location',
                        'location_code',
                        'updated_at',
                    ]
                );

                $affectedTotal += $affected ?? count($payload);

                $updatedSource = DB::table($this->sourceTable)
                    ->whereIn('id', $payloadIds)
                    ->update([
                        'with_ctc'   => 1,
                        'updated_at' => now(), // optional bookkeeping
                    ]);
            });

            $this->info("Write complete. Affected rows: {$affectedTotal}");
        }

        $bar->finish();
        $this->newLine(2);

        // --- NEW: Display ALL skipped records (no truncation) ---
        if (!empty($skipped)) {
            $this->warn("Skipped records: " . count($skipped));
            foreach ($skipped as $s) {
                $this->line(' - ' . json_encode($s));
            }
        }

        // --- UPDATED: Display ALL failures (no truncation) ---
        if (!empty($failures)) {
            $this->warn("API call failures: " . count($failures));
            foreach ($failures as $f) {
                $this->line(' - ' . json_encode($f));
            }
        }


        //Save command result/report when requested
        if ((bool) $this->option('save-report')) {
            $now = now();

            // Default to storage/logs
            $defaultFilename = 'cedula_backlog_report-' . $now->format('Ymd-His') . '.json';
            $customPath = $this->option('report-path');

            $logsDir   = storage_path('logs');
            $finalPath = $customPath
                ? (preg_match('#^([A-Za-z]:\\\\|/|\\\\)#', $customPath) // absolute (Windows or Unix)
                    ? $customPath
                    : rtrim($logsDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($customPath, '/\\'))
                : rtrim($logsDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $defaultFilename;

            // Build the report payload
            $report = [
                'meta' => [
                    'timestamp'        => $now->toDateTimeString(),
                    'dry_run'          => (bool) $this->option('dry-run'),
                    'source_table'     => $this->sourceTable,
                    'target_table'     => $this->targetTable,
                    'target_uniqueKey' => $this->targetUniqueKey,
                ],
                'counts' => [
                    'estimated_source_rows' => $estimatedTotal,
                    'processed'             => $processed,
                    'planned_total'         => count($payload),
                    'planned_insert'        => $wouldInsert ?? 0,
                    'planned_update'        => $wouldUpdate ?? 0,
                    'affected_total'        => $affectedTotal,
                    'skipped'               => count($skipped),
                    'failures'              => count($failures),
                ],
                'skipped'  => $skipped,
                'failures' => $failures,
                'payload_summary' => array_map(function ($p) {
                    return [
                        'payment_details_id'        => $p['payment_details_id'],
                        'merchant_reference_number' => $p['merchant_reference_number'],
                        'ctc_number'                => $p['ctc_number'],
                        'taxpayer_type'             => $p['taxpayer_type'],
                    ];
                }, $payload),
            ];

            try {
                // Ensure logs directory exists and write the JSON report
                File::ensureDirectoryExists(dirname($finalPath));
                File::put($finalPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

                $this->info("Report saved: {$finalPath}");
                Log::info('Cedula backlog report generated', ['path' => $finalPath]);
            } catch (\Throwable $e) {
                $this->error('Failed to save report: ' . $e->getMessage());
                Log::error('Failed to save cedula backlog report', [
                    'path'  => $finalPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }


        return Command::SUCCESS;
    }

    private function parseDate($value): ?string
    {
        if (empty($value)) return null;
        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function parseDateTime($value): ?string
    {
        if (empty($value)) return null;
        try {
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function toDecimal($value): float
    {
        if (is_numeric($value)) {
            return round((float) $value, 2);
        }
        return 0.00;
    }
}
