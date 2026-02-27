<?php

namespace App\Services\Ecedula;

use Illuminate\Support\Facades\Http;

class ECedulaDataGetter
{
  protected string $baseUrl;
  protected string $token;


  public function __construct()
  {
    $this->baseUrl = config('app.pay_api_url'); 
    $this->token = config('app.pay_api_token');
  }

  public function getCedulaDetails(string $merchantReferenceNumber)
  {
    $response = Http::withHeaders([
      'Authorization' => 'Bearer ' . $this->token,
      'Cookie'        => 'PHPSESSID=0jdvcr23anapbll6ma0ef789j4',
    ])->post("{$this->baseUrl}/cedula-details", [
      'merchant_reference_number' => $merchantReferenceNumber,
    ]);

    if ($response->failed()) {
      return [
        'status' => $response->status(),
        'error' => $response->body(),
      ];
    }

    return [
      'status' => $response->status(),
      'data' => $response['records'] ?? null,
    ];
  }
}
