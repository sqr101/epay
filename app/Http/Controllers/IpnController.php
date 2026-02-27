<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Mail\PaymentMail;
use App\Models\Departments;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\UploadedFiles;
use App\Models\PaymentDetails;
use App\Models\ApplicationType;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\NatureCollections;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Services\Etracs\EtracsPosting;
use Illuminate\Support\Facades\Storage;
use App\Models\EtracsPostingLogs;
use Illuminate\Support\Facades\Log;
use App\Services\Ecedula\ECedulaDataGetter;
use App\Models\CedulaDetails;
use App\Services\Ecedula\ECedulaPosting;
use App\Helpers\ApplicationTypeCounterHelper;
use App\Helpers\NameFormatter;

class IpnController extends Controller
{
  //
  protected EtracsPosting $eorPostingService;
  protected ECedulaDataGetter $cedulaDataGetter;
  protected ECedulaPosting $ectcService;



  public function __construct(EtracsPosting $eorPostingService, ECedulaDataGetter $cedulaDataGetter, ECedulaPosting $ectcService)
  {
    $this->eorPostingService = $eorPostingService;
    $this->cedulaDataGetter = $cedulaDataGetter;
    $this->ectcService = $ectcService;
  }

  public function ipn(Request $rq)
  {
    try {
      $data = PaymentDetails::with(['eorFile', 'cedulaFile'])
        ->where('merchant_reference_number', $rq->merchant_reference_number)
        ->first();
      if ($data) {
        $eorPath = [
          'filePath' => $data->eorFile['file_path'] ?? '',
          'fileName' => $data->eorFile['file_name'] ?? '',
        ];

        $cedulaPath = [
          'filePath' => $data->cedulaFile['file_path'] ?? '',
          'fileName' => $data->cedulaFile['file_name'] ?? '',
        ];
        return response()->json([
          'status' => 200,
          'message' => 'Successful',
          'data' => [
            'or_no' => $data->id,
            'eor' => isset($data->eorFile) ? $eorPath : '',
            'cedula' => isset($data->cedulaFile) ? $cedulaPath : '',
          ]
        ]);
      }
      $result = $rq->other_details;

      //    return PaymentDetails::with('natureCollections')->find(1)->toArray();
      $department = Departments::with('applicationTypes')->where('abbreviation', $result["department"])->first();
      if (!$department) {
        return response()->json([
          'status' => 404,
          'error' => 'Department not found.'
        ], 404);
      }


      return DB::transaction(function () use ($result, $department) {
        $applicationType = ApplicationTypeCounterHelper::incrementCounter((int) $result["application_type_id"]);
        $year = Carbon::now()->year;
        $eorNumber = $applicationType->code . '-' . $year . '-' . str_pad($applicationType->counter, 5, '0', STR_PAD_LEFT);
        $eorWithoutPrefix = $year . '-' . str_pad($applicationType->counter, 5, '0', STR_PAD_LEFT);

        $new_payment = new PaymentDetails;
        $new_payment->amount = $result["amount"];
        $new_payment->transaction_type = $result["transaction_type"];
        $new_payment->merchant_reference_number = $result["merchant_reference_number"];
        $new_payment->payor = $result["payor"] ?? $result["full_name"] ?? "";
        $new_payment->ref_no = $result["ref_no"];
        $new_payment->ref_no2 = $result["ref_no2"];
        $new_payment->ref_no3 = $result["ref_no3"];
        $new_payment->invoice_no = $result["invoice_no"];
        $new_payment->department_id = $department->id;
        $new_payment->application_type_id = $result["application_type_id"];
        $new_payment->email = $result["email"];
        $new_payment->remarks = $result["remarks"];
        $new_payment->mode_payment = 'landbank';
        $new_payment->order_of_payment = $result["transaction_type"];
        $new_payment->fund_code = $result["fund_code"] ?? "101";
        $new_payment->transaction_no = $result["merchant_reference_number"];
        $new_payment->transaction_date = $result["transaction_date"] ?? Carbon::now();
        $new_payment->location = $result["location"] ?? "Butuan";
        $new_payment->location_code = $result["location_code"] ?? "8600";
        $new_payment->originator = $result["originator"];
        $new_payment->eor = $eorNumber;
        $new_payment->save();

        if (is_iterable($result['new_collection'])) {
          foreach ($result['new_collection'] as $nature_collection) {
            $new_nature_collection = new NatureCollections;
            $new_nature_collection->payment_id = $new_payment->id;
            $new_nature_collection->name = $nature_collection['name'];
            $new_nature_collection->amount = $nature_collection['amount'];
            $new_nature_collection->quantity = $nature_collection['quantity'];
            $new_nature_collection->account_code = $nature_collection['account_code'];
            $new_nature_collection->save();
          }
        }
        $data = PaymentDetails::with('natureCollections')->find($new_payment->id)->toArray();
        if ($result["eor"]) {
          // return $data;
          $filepath = "Payments/$new_payment->id/";
          $filename = "eor.pdf";
          $new_eor = new UploadedFiles;
          $new_eor->file_path = $filepath;
          $new_eor->file_name = $filename;
          $new_eor->payment_id = $new_payment->id;
          $new_eor->type = "EOR";
          $new_eor->save();
          $frontendUrl = config('app.frontend_url');
          $url = $frontendUrl . '/payment/payment-details?merchant_reference_number=' . $data['merchant_reference_number'];
          $data['url'] = $url;
          $pdf = Pdf::loadView('pdf.eor', $data);
          $eorPath = [
            'filePath' => $filepath,
            'fileName' => $filename,
          ];
          Storage::put($filepath . $filename, $pdf->output());
        }
        if ($result['originator'] == 'etracs') {
          $payload = [
            'merchant_type' => 2,
            'etracs_ref_no' => Str::replaceFirst("BP-", "", $result['merchant_reference_number']),
            'eor_no' => $applicationType->counter,
            'eor_date' => isset($result['transaction_date']) ? Carbon::parse($result['transaction_date'])->format('m/d/y') : Carbon::now()->format('m/d/y'),
            'manual_posting' => ''
          ];
          $resultPosting = $this->eorPostingService->postEtracs($payload);
          $log = new EtracsPostingLogs;
          $log->payment_id = $new_payment->id;
          $log->request_response = json_encode($resultPosting);
          $log->save();
          if ($resultPosting['status'] != 200) {
            // Handle error accordingly
            throw new \Exception('Etracs posting failed: ' . ($resultPosting['error'] ?? 'Unknown error'));
          }
          $cedula = $this->cedulaDataGetter->getCedulaDetails($result['merchant_reference_number']);
          if ($cedula['status'] == 200 && !empty($cedula['data'])) {
            if ((float)$cedula['data']['basic_community_tax'] != 0 && (float)$cedula['data']['additional_community_tax'] != 0) {
              if ($cedula['data']['taxpayer_type'] == 'CORPORATE') {
                $filepath = "Payments/$new_payment->id/";
                $filename = "corporateCedula.pdf";
                $type = "Cedula-Corporation";
                $pdfType = 'pdf.corporateCedula';

                $applicationType = ApplicationTypeCounterHelper::incrementCounter((int) 15);
                $year = Carbon::now()->year;
                $ctcNumber = $applicationType->code . '' . $year . '' . str_pad($applicationType->counter, 8, '0', STR_PAD_LEFT);

                $new_cedula = new UploadedFiles;
                $new_cedula->file_path = $filepath;
                $new_cedula->file_name = $filename;
                $new_cedula->payment_id = $new_payment->id;
                $new_cedula->type = $type;
                $new_cedula->save();
                $cedula['data']['ctc_number'] = $ctcNumber;
                $pdf = Pdf::loadView($pdfType, $cedula['data']);
                $cedulaPath = [
                  'filePath' => $filepath,
                  'fileName' => $filename,
                ];
                Storage::put($filepath . $filename, $pdf->output());
                $new_cedula_details = new CedulaDetails;
                $new_cedula_details->payment_details_id = $new_payment->id;
                $new_cedula_details->ctc_number = $ctcNumber;
                $new_cedula_details->taxpayer_type = $cedula['data']['taxpayer_type'];
                $new_cedula_details->merchant_reference_number = $cedula['data']['merchant_reference_number'];
                $new_cedula_details->place_of_issue = $cedula['data']['place_of_issue'];
                $new_cedula_details->date_issue = Carbon::parse($cedula['data']['date_issue'])->format('Y-m-d');
                $new_cedula_details->tin = $cedula['data']['tin'];
                $new_cedula_details->principal_place_of_business_address = $cedula['data']['principal_place_of_business_address'];
                $new_cedula_details->kind_of_organization = $cedula['data']['kind_of_organization'];
                $new_cedula_details->place_of_incorporation = $cedula['data']['place_of_incorporation'];
                $new_cedula_details->date_of_registration_incorporation = Carbon::parse($cedula['data']['date_of_registration_incorporation'])->format('Y-m-d');
                $new_cedula_details->nature_of_business = $cedula['data']['nature_of_business'];
                $new_cedula_details->basic_community_tax = $cedula['data']['basic_community_tax'];
                $new_cedula_details->additional_community_tax = $cedula['data']['additional_community_tax'];
                $new_cedula_details->transaction_date_time = $cedula['data']['transaction_date_time'];
                $new_cedula_details->save();

                $payload = [
                  'merchant_type' => 2,
                  'etracs_ref_no' => Str::replaceFirst("BP-", "", $result['merchant_reference_number']),
                  'ectc_no'       => $applicationType->counter,
                  'ectc_date'     => Carbon::parse($cedula['data']['transaction_date_time'])->format('m/d/y'),
                  'manual_posting' => ''
                ];
                $resultCtc = $this->ectcService->postEctc($payload, $new_payment->id);
                $new_payment->with_ctc = true;
                $new_payment->save();
                $new_cedula_details->is_posted = true;
                $new_cedula_details->save();
              } else if ($cedula['data']['taxpayer_type'] == 'INDIVIDUAL') {
                $filepath = "Payments/$new_payment->id/";
                $filename = "individualCedula.pdf";
                $type = "Cedula-Individual";
                $pdfType = 'pdf.individualCedula';

                $applicationType = ApplicationTypeCounterHelper::incrementCounter((int) 14);

                $year = Carbon::now()->year;
                $ctcNumber = $applicationType->code . '' . $year . '' . str_pad($applicationType->counter, 8, '0', STR_PAD_LEFT);

                $new_cedula = new UploadedFiles;
                $new_cedula->file_path = $filepath;
                $new_cedula->file_name = $filename;
                $new_cedula->payment_id = $new_payment->id;
                $new_cedula->type = $type;
                $new_cedula->save();
                $cedula['data']['ctc_number'] = $ctcNumber;
                $surname = $cedula['data']['taxpayer_name']['surname'] ?? '';
                $middle_name = $cedula['data']['taxpayer_name']['middle_name'] ?? '';
                $first_name = $cedula['data']['taxpayer_name']['first_name'] ?? '';
                $cedula['data']['taxpayer_name'] = NameFormatter::formatTaxpayerName($cedula['data']['taxpayer_name']);;
                $pdf = Pdf::loadView($pdfType, $cedula['data']);
                $cedulaPath = [
                  'filePath' => $filepath,
                  'fileName' => $filename,
                ];
                Storage::put($filepath . $filename, $pdf->output());
                $new_cedula_details = new CedulaDetails;
                $new_cedula_details->payment_details_id = $new_payment->id;
                $new_cedula_details->ctc_number = $ctcNumber;
                $new_cedula_details->surname = $surname;
                $new_cedula_details->middle_name = $middle_name;
                $new_cedula_details->first_name = $first_name;
                $new_cedula_details->taxpayer_type = $cedula['data']['taxpayer_type'];
                $new_cedula_details->merchant_reference_number = $cedula['data']['merchant_reference_number'] ?? null;
                $new_cedula_details->place_of_issue = $cedula['data']['place_of_issue'] ?? null;
                $new_cedula_details->date_issue = isset($cedula['data']['date_issue'])
                  ? Carbon::parse($cedula['data']['date_issue'])->format('Y-m-d')
                  : null;
                $new_cedula_details->company_full_name = $cedula['data']['company_full_name'] ?? null;
                $new_cedula_details->tin = $cedula['data']['tin'] ?? null;
                $new_cedula_details->address = $cedula['data']['address'] ?? null;
                $new_cedula_details->sex = $cedula['data']['sex'] ?? null;
                $new_cedula_details->date_of_birth = isset($cedula['data']['date_of_birth'])
                  ? Carbon::parse($cedula['data']['date_of_birth'])->format('Y-m-d')
                  : null;
                $new_cedula_details->gross_receipts_or_earnings = $cedula['data']['gross_receipts_or_earnings'] ?? null;
                $new_cedula_details->principal_place_of_business_address = $cedula['data']['principal_place_of_business_address'] ?? null;
                $new_cedula_details->kind_of_organization = $cedula['data']['kind_of_organization'] ?? null;
                $new_cedula_details->place_of_incorporation = $cedula['data']['place_of_incorporation'] ?? null;
                $new_cedula_details->date_of_registration_incorporation = isset($cedula['data']['date_of_registration_incorporation'])
                  ? Carbon::parse($cedula['data']['date_of_registration_incorporation'])->format('Y-m-d')
                  : null;
                $new_cedula_details->nature_of_business = $cedula['data']['nature_of_business'] ?? null;
                $new_cedula_details->basic_community_tax = $cedula['data']['basic_community_tax'] ?? null;
                $new_cedula_details->additional_community_tax = $cedula['data']['additional_community_tax'] ?? null;
                $new_cedula_details->transaction_date_time = $cedula['data']['transaction_date_time'];
                $new_cedula_details->save();

                $payload = [
                  'merchant_type' => 2,
                  'etracs_ref_no' => Str::replaceFirst("BP-", "", $result['merchant_reference_number']),
                  'ectc_no'       => $applicationType->counter,
                  'ectc_date'     => Carbon::parse($cedula['data']['transaction_date_time'])->format('m/d/y'),
                  'manual_posting' => ''
                ];
                $resultCtc = $this->ectcService->postEctc($payload, $new_payment->id);
                $new_payment->with_ctc = true;
                $new_payment->save();
                $new_cedula_details->is_posted = true;
                $new_cedula_details->save();
              }
            }
          }
          Mail::to($data['email'])
            ->queue((new PaymentMail($new_eor ?? null, $new_cedula ?? null))->afterCommit());
          return response()->json([
            'result' => $resultPosting
          ]);
        } else {
          $allowed = $result["onSuccessCallbackUrl"]["params"];
          $filtered = collect($result)->only($allowed)->toArray();
          $filtered['date_of_payment'] = Carbon::now();
          $filtered['paid_amount'] = $result["amount"];
          $filtered["or_no"] = $eorNumber;
          $filtered["eor_download"] = "http://epay01.a.staging.butuan.gov.ph/payment/downloadables?type=eor&merchant_reference_number={$result['merchant_reference_number']}";
          $filtered["cedula_download"] = "http://epay01.a.staging.butuan.gov.ph/payment/downloadables?type=cedula&merchant_reference_number={$result['merchant_reference_number']}";
          $filtered["apiKey"] = "dbb0cf7063d880f7d416cc137a24f3625be78529196e8d91d360fef1994e76ef";
          $response = Http::post($result["onSuccessCallbackUrl"]["link"], ["data" => json_encode($filtered)])->throw();
          return $response->body();
        }
      });
    } catch (\Illuminate\Http\Client\RequestException $e) {
      $body = $e->response->body();
      Log::error('IPN callback request failed', [
        'url'      => data_get($result, 'onSuccessCallbackUrl.link'),
        'merchant_reference_number' => data_get($result, 'merchant_reference_number'),
        'status'   => optional($e->response)->status(),
        'response' => optional($e->response)->body(),
        'message'  => $e->getMessage(),
      ]);

      return response()->json([
        'error'  => 'Ipn request failed',
        'status' => optional($e->response)->status(),
        'body'   => optional($e->response)->body(),
      ], 500);
    } catch (\Throwable $e) { // 👈 catches your Etracs exception

      Log::error('Etracs posting error', [
        'merchant_reference_number' => data_get($result, 'merchant_reference_number'),
        'message' => $e->getMessage(),
        'trace'   => $e->getTraceAsString(),
      ]);

      return response()->json([
        'error' => 'Etracs posting failed',
        'message' => $e->getMessage(),
      ], 500);
    }
  }
}
