<?php

namespace App\Console\Commands;

use Throwable;
use App\Mail\PaymentMail;
use App\Models\CedulaDetails;
use App\Models\PaymentDetails;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;

class SendBacklogEmails extends Command
{
    // Added reporting-related options ONLY.
    protected $signature = 'backlog:emails
        {--save-report : Save a JSON report to storage/logs}
        {--report-path= : Custom output path (defaults to storage/logs/backlog_emails-YYYYmmdd-His.json)}';

    protected $description = 'One-time command to send emails for all CedulaDetails records.';

    private const INPUT_IDS = 
[
    1, 2, 3, 4, 5, 6, 7, 8, 9, 11, 12, 13, 14, 15, 16, 20, 21, 22, 23, 24, 25, 26,
    27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46,
    47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66,
    67, 68, 69, 70, 71, 72, 73, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87,
    88, 89, 90, 91, 92, 93, 94, 95, 96, 97, 98, 99, 100, 101, 102, 103, 104, 105,
    106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120, 121,
    122, 123, 124, 125, 126, 127, 128, 129, 130, 131, 132, 133, 134, 135, 136, 137,
    138, 139, 140, 141, 142, 148
];

    public function handle(): int
    {
        $this->info('Fetching all CedulaDetails records…');

        // Fetch ALL records—no conditions
        $rows = PaymentDetails::whereIn('id', self::INPUT_IDS)
            ->with('eorFile')
            ->with('cedulaFile')
            ->get();

        if ($rows->isEmpty()) {
            $this->info('No records found.');
            return self::SUCCESS;
        }

        $this->info('Sending emails for ' . $rows->count() . ' record(s)…');

        $processed = 0;
        $failed    = 0;

        // Reporting collections
        $successes = []; // successfully processed (sent)
        $skipped   = []; // missing email
        $failures  = []; // exceptions/errors

        $bar = $this->output->createProgressBar($rows->count());
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% | Elapsed: %elapsed:6s% | Remaining: %remaining:6s% ');
        $bar->start();
        foreach ($rows as $row) {
            try {
                // Prepare recipient email (change if your column name differs)
                $recipientEmail = $row->email; // e.g., $row->email

                // If a record has no email, skip
                if (empty($recipientEmail)) {
                    $skipped[] = [
                        'payment_id' => $row->id ?? null,
                        'reason'     => 'Missing recipient email',
                    ];
                    $failed++;
                    $bar->advance();
                    continue;
                }

                // Prepare payload for your PaymentMail (adjust as needed)
                $new_eor    = $row->eorFile ?? null;
                $new_cedula = $row->cedulaFile ?? null;

                // Use a transaction so afterCommit() works
                DB::beginTransaction();

                Mail::to($recipientEmail)
                    ->queue((new PaymentMail($new_eor, $new_cedula))->afterCommit());

                DB::commit();
                $processed++;

                // Reporting success entry
                $successes[] = [
                    'payment_id'  => $row->id ?? null,
                    'to'          => $recipientEmail,
                    'transaction' => $row->merchant_reference_number,
                    'status'      => 'sent', // reflects intended action
                    'eor_file'    => $new_eor ? ($new_eor['file_path'] . $new_eor['file_name'] ?? null) : null,
                    'cedula_file' => $new_cedula ? ($new_cedula['file_path'] . $new_cedula['file_name'] ?? null) : null,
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

        $bar->finish();
        $this->newLine();

        $this->info("Backlog processing complete. Sent: {$processed}, Skipped/Failed: {$failed}");

        // Save JSON report if requested
        if ((bool) $this->option('save-report')) {
            $now = now();
            $defaultFilename = 'backlog_emails-' . $now->format('Ymd-His') . '.json';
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
                    'command'   => 'backlog:emails',
                    'source'    => 'PaymentDetails',
                    'ids_count' => count(self::INPUT_IDS),
                ],
                'counts' => [
                    'requested' => count(self::INPUT_IDS),
                    'found'     => $rows->count(),
                    'sent'    => $processed,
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
                Log::info('Backlog emails report generated', ['path' => $finalPath]);
            } catch (Throwable $e) {
                $this->error('Failed to save report: ' . $e->getMessage());
                Log::error('Failed to save backlog emails report', [
                    'path'  => $finalPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return self::SUCCESS;
    }
}
