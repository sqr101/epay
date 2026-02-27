<?php

namespace App\Console\Commands;

use Throwable;
use App\Mail\PaymentMail;
use App\Models\ActivityLog;
use App\Models\CedulaDetails;
use App\Models\PaymentDetails;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class UpdatePayorNames extends Command
{
    // Added reporting-related options ONLY.
    protected $signature = 'payorNames:update
        {--save-report : Save a JSON report to storage/logs}
        {--report-path= : Custom output path (defaults to storage/logs/update_payor_names-YYYYmmdd-His.json)}';

    protected $description = 'One-time command to send update names for all Payment_Details records.';



    public function handle(): int
    {
        $this->info('Fetching all Payment_Details records…');

        // Fetch ALL records—no conditions
        $rows = PaymentDetails::where('payor', '')
            ->get();

        if ($rows->isEmpty()) {
            $this->info('No records found.');
            return self::SUCCESS;
        }

        $this->info('Updating Names for ' . $rows->count() . ' record(s)…');

        $processed = 0;
        $failed    = 0;

        // Reporting collections
        $successes = []; // successfully processed (updated)
        $skipped   = []; // missing email
        $failures  = []; // exceptions/errors


        // === Progress bar setup ===

        // === Progress bar setup (added) ===
        $bar = $this->output->createProgressBar($rows->count());
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% | Elapsed: %elapsed:6s% | Remaining: %remaining:6s% ');
        $bar->start();


        foreach ($rows as $row) {
            try {
                // Prepare recipient email (change if your column name differs)
                $log = ActivityLog::where('details', 'like', "%{$row->merchant_reference_number}%")
                    ->where('action', 'like', "%ipn.handle%")->first();
                $name = strtoupper(data_get($log, 'details.body.other_details.full_name')); // e.g., $row->email

                // If a record has no email, skip
                if (empty($name)) {
                    $skipped[] = [
                        'payment_id' => $row->id ?? null,
                        'reason'     => 'name not found',
                        'name'       => $name ?? null,
                    ];
                    $failed++;

                    // advance progress bar on skip (added)
                    $bar->advance();

                    continue;
                }

                // Use a transaction so afterCommit() works
                DB::beginTransaction();
                $row->payor = $name;
                $row->save();
                $data = PaymentDetails::with(['natureCollections'])->find($row->id)->toArray();

                $filepath = "Payments/$row->id/";
                $filename = "eor.pdf";

                $frontendUrl = config('app.frontend_url');
                $url = $frontendUrl . '/payment/payment-details?merchant_reference_number=' . $data['merchant_reference_number'];

                $data['url'] = $url;
                $data['payor'] = $name;
                $pdf = Pdf::loadView('pdf.eor', $data);
                Storage::put($filepath . $filename, $pdf->output());




                DB::commit();
                $processed++;

                // Reporting success entry
                $successes[] = [
                    'payment_id'  => $row->id ?? null,
                    'transaction' => $row->merchant_reference_number,
                    'name'        => $name,
                    'status'      => 'updated', // reflects intended action

                ];
            } catch (Throwable $e) {
                // Roll back if we opened a transaction
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }

                Log::error('Backlog email sending failed', [
                    'payment_id' => $row->id ?? null,
                    'email'      => $row->email ?? null,
                    'error'      => $e->getMessage(),
                ]);

                $failures[] = [
                    'payment_id' => $row->id ?? null,
                    'email'      => $row->email ?? null,
                    'error'      => $e->getMessage(),
                ];

                $failed++;
            }
            $bar->advance();
        }

        // finish progress bar & add a newline for clean output (added)
        $bar->finish();
        $this->newLine();


        $this->info("Backlog processing complete. Updated: {$processed}, Skipped/Failed: {$failed}");

        // Save JSON report if requested
        if ((bool) $this->option('save-report')) {
            $now = now();
            $defaultFilename = 'update_payor_names-' . $now->format('Ymd-His') . '.json';
            $customPath      = $this->option('report-path');

            $logsDir   = storage_path('logs');
            $finalPath = $customPath
                ? (preg_match('#^([A-Za-z]:\\\\|/|\\\\)#', $customPath) // absolute path (Windows/Unix)
                    ? $customPath
                    : rtrim($logsDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($customPath, '/\\'))
                : rtrim($logsDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $defaultFilename;

            $report = [
                'meta' => [
                    'timestamp' => $now->toDateTimeString(),
                    'command'   => 'payorNames:update',
                    'source'    => 'PaymentDetails',
                ],
                'counts' => [
                    'found'     => $rows->count(),
                    'updated'   => $processed,
                    'skipped'   => count($skipped),
                    'failures'  => count($failures),
                ],
                'successes' => $successes, // can be large
                'skipped'   => $skipped,
                'failures'  => $failures,
            ];

            try {
                File::ensureDirectoryExists(dirname($finalPath));
                File::put($finalPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

                $this->info("Report saved: {$finalPath}");
                Log::info('Update Payor Names report generated', ['path' => $finalPath]);
            } catch (Throwable $e) {
                $this->error('Failed to save report: ' . $e->getMessage());
                Log::error('Failed to save update payor names report', [
                    'path'  => $finalPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return self::SUCCESS;
    }
}
