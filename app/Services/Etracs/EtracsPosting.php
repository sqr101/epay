<?php

namespace App\Services\Etracs;

use Illuminate\Support\Facades\Http;

class EtracsPosting
{
  protected string $baseUrl;

  public function __construct()
  {
    $this->baseUrl = config('app.etracs_api_url');
  }
  public function postEtracs(array $payload)
  {
    $response = Http::withOptions([
      'verify' => false,
    ])->withHeaders([
      'Content-Type' => 'application/x-www-form-urlencoded',
      'Cookie' => '_ButuanOS=HSmWco7jBhkYbkR000bmYla5g6SGKHX9dOeMqPGF',
    ])->asForm()->post("{$this->baseUrl}/eor_posting/BPLS", $payload);

    if ($response->failed()) {
      return [
        'status' => $response->status(),
        'error' => $response->body(),
      ];
    }

    return [
      'status' => $response->status(),
      'data' => $response->json(),
    ];
  }
}
