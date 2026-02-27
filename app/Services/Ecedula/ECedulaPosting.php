<?php

namespace App\Services\Ecedula;

use Illuminate\Support\Facades\Http;
use App\Models\ECedulaPostingLogs;

class ECedulaPosting
{
  protected string $baseUrl;

  public function __construct()
  {
    $this->baseUrl = config('app.etracs_api_url');
  }
  public function postEctc(array $payload, int $paymentId)
  {
    $response = Http::withOptions([
      'verify' => false,
    ])->asForm()->post("{$this->baseUrl}/ectc_posting", $payload);

    $log = new ECedulaPostingLogs;
    $log->payment_id = $paymentId;
    $log->payload = json_encode($payload);
    $log->request_response = json_encode([
      'status' => $response->status(),
      'data' => $response->body(),
    ]);
    $log->save();

    if ($response->successful()) {
      return [
        'status' => $response->status(),
        'data' => $response->json(),
      ];
    }

    // Handle errors 
    throw new \Exception('Etracs posting failed: ' . ($response->body() ?? 'Unknown error'));
    return [
      'status' => $response->status(),
      'error' => $response->body(),
    ];
  }
}
