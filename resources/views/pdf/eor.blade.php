<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Electronic Official Receipt</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      font-size: 10px;
      background: white;
      margin: 0;
      padding: 0;
    }

    .page {
      width: 90%;
      background: white;
      position: relative;
      padding: 10mm;
    }

    /* Watermark */
    .watermark {
      position: absolute;
      top: 30%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 30px;
      font-weight: 900;
      color: rgba(200, 150, 255, 0.2);
      white-space: nowrap;
      pointer-events: none;
      z-index: 1;
      letter-spacing: 1px;
    }

    .content {
      position: relative;
      border: 1.5px solid #000;
      z-index: 1;
    }

    /* Header */
    .header {
      display: grid;
      grid-template-columns: 120px 1fr 120px;
      align-items: center;
      padding: 15px 20px;
      border-bottom: 1.5px solid #000;
      min-height: 100px;
    }

    .logo-left,
    .logo-right {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo-left img,
    .logo-right img {
      max-width: 80px;
      height: auto;
    }

    .header-center {
      text-align: center;
    }

    .header-title {
      font-size: 18px;
      font-weight: 900;
      margin-bottom: 5px;
      letter-spacing: 1px;
    }

    .header-subtitle {
      font-size: 11px;
      font-weight: 600;
      margin-bottom: 2px;
    }

    .header-dept {
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 2px;
    }

    .header-location {
      font-size: 11px;
      font-weight: 600;
    }

    /* Info Rows */
    .info-row {
      border-bottom: 1.5px solid #000;
      height: 25px;
      overflow: hidden;
    }

    .info-row table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .info-row td {
      padding: 5px 8px;
      vertical-align: middle;
    }

    .info-left {
      width: 63%;
      border-right: 1.5px solid #000;
    }

    .info-right {
      width: 37%;
      text-align: center;
    }

    .computerized {
      font-size: 9px;
      font-weight: 600;
    }

    .original-label {
      font-size: 9px;
      font-weight: 600;
    }

    .dt-label {
      font-size: 9px;
      font-weight: 600;
    }

    .dt-value {
      font-size: 10px;
      font-weight: 400;
    }

    .eor-number {
      font-size: 16px;
      font-weight: 600;
    }

    /* Payor Row */
    .payor-row {
      border-bottom: 1.5px solid #000;
    }

    .payor-row table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .payor-left-cell {
      width: 63%;
      border-right: 1.5px solid #000;
      padding: 6px 8px;
      vertical-align: top;
    }

    .payor-right-cell {
      width: 37%;
      padding: 0;
      vertical-align: top;
    }

    .payor-label {
      font-size: 9px;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .payor-value {
      font-size: 10px;
      min-height: 20px;
    }

    /* Nested table in payor right */
    .payor-right-table {
      width: 100%;
      border-collapse: collapse;
    }

    .payor-right-top-cell {
      border-bottom: 1.5px solid #000;
      padding: 6px 8px;
      text-align: center;
      font-size: 10px;
      font-weight: 600;
    }

    .payor-right-bottom-cell {
      padding: 6px 8px;
      text-align: center;
    }

    .fund-label {
      font-size: 9px;
      font-weight: 600;
      margin-bottom: 2px;
    }

    .fund-value {
      font-size: 10px;
      font-weight: 700;
    }

    /* Items Table */
    .items-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .items-table th {
      background: #f5f5f5;
      padding: 5px 5px;
      font-size: 9px;
      font-weight: 700;
      border-bottom: 1.5px solid #000;
      text-align: center;
    }

    .items-table th:first-child {
      text-align: left;
      width: 55%;
    }

    .items-table th:nth-child(2) {
      width: 25%;
    }

    .items-table th:nth-child(3) {
      width: 20%;
    }

    .items-table td {
      padding: 4px 5px;
      font-size: 9px;
      border-bottom: 1.5px solid #000;
      vertical-align: middle;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .items-table td:nth-child(2),
    .items-table td:nth-child(3) {
      border-left: 1.5px solid #000;
      text-align: right;
    }

    .items-table td:first-child {
      width: 55%;
    }

    .items-table td:nth-child(2) {
      width: 25%;
    }

    .items-table td:nth-child(3) {
      width: 20%;
    }

    /* Total Row */
    .total-row {
      background: #f5f5f5;
    }

    .total-row td:first-child {
      font-size: 12px;
      font-weight: 900;
    }

    .total-row td:last-child {
      font-size: 14px;
      font-weight: 900;
    }

    /* Amount in Words */
    .amount-words {
      padding: 6px 8px;
      border-bottom: 1.5px solid #000;
    }

    .amount-words-label {
      font-size: 9px;
      font-weight: 600;
    }

    .amount-words-value {
      font-size: 10px;
      font-weight: 700;
    }

    /* Payment Details */
    .payment-section {
      padding: 12px 8px;
    }

    .payment-section table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .payment-left-cell {
      width: 58%;
      vertical-align: top;
      padding-right: 15px;
    }

    .payment-right-cell {
      width: 42%;
      text-align: center;
      vertical-align: middle;
    }

    .payment-title {
      font-size: 11px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .payment-item {
      font-size: 9px;
      margin-bottom: 4px;
    }

    .payment-label {
      font-weight: 600;
    }

    .qr-code {
      width: 130px;
      height: 130px;
      /* border: 2px solid #000; */
      margin: 0 auto;
      background: repeating-linear-gradient(0deg,
          #000 0px,
          #000 2px,
          transparent 2px,
          transparent 5px),
        repeating-linear-gradient(90deg,
          #000 0px,
          #000 2px,
          transparent 2px,
          transparent 5px);
      position: relative;
    }

    .qr-corner {
      position: absolute;
      width: 22px;
      height: 22px;
      border: 3px solid #000;
    }

    .qr-corner.tl {
      top: 8px;
      left: 8px;
    }

    .qr-corner.tr {
      top: 8px;
      right: 8px;
    }

    .qr-corner.bl {
      bottom: 8px;
      left: 8px;
    }

    .qr-logo {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 30px;
      height: 30px;
      background: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .qr-logo img {
      max-width: 25px;
      height: auto;
    }
  </style>
</head>

<body>
  <div class="page">
    <div class="watermark">ELECTRONIC OFFICIAL RECEIPT</div>

    <div class="content">
      <!-- Header -->
      <div class="header">
        <table width="100%" style="padding:15px 20px; border-collapse:collapse;">
          <tr>
            <!-- Left Logo -->
            <td align="center" width="20%">
              <img src="{{ public_path('images/ph-logo.png') }}" alt="PHG Seal" style="width:80px; height:80px; object-fit:contain;">
            </td>

            <!-- Center Text -->
            <td align="center" width="60%">
              <div style="font-size:18px; font-weight:900; margin-bottom:5px; letter-spacing:1px;">
                ELECTRONIC OFFICIAL RECEIPT
              </div>
              <div style="font-size:11px; font-weight:600; margin-bottom:2px;">
                Republic of the Philippines
              </div>
              <div style="font-size:12px; font-weight:700; margin-bottom:2px;">
                CITY TREASURY DEPARTMENT
              </div>
              <div style="font-size:11px; font-weight:600;">
                City of Butuan
              </div>
            </td>

            <!-- Right Logo -->
            <td align="center" width="20%">
              <img src="{{ public_path('images/cleanLogo.png') }}" alt="City Seal" style="width:80px; height:80px; object-fit:contain;">
            </td>
          </tr>
        </table>



      </div>

      <!-- Info Row 1 -->
      <div class="info-row">
        <table>
          <tr>
            <td class="info-left">
              <span class="computerized">Computerized A.F. 51-C</span>
            </td>
            <td class="info-right">
              <span class="original-label">ORIGINAL</span>
            </td>
          </tr>
        </table>
      </div>

      <!-- Date Time Row -->
      <div class="info-row">
        <table>
          <tr>
            <td class="info-left">
              <span class="dt-label">Date:</span>
              <span class="dt-value">{{ Carbon\Carbon::parse($created_at)->setTimezone('Asia/Manila')->format('Y-m-d') }}</span>
              &nbsp;&nbsp;&nbsp;
              <span class="dt-label">Time:</span>
              <span class="dt-value">{{ Carbon\Carbon::parse($created_at)->setTimezone('Asia/Manila')->format('h:i A') }}</span>
            </td>
            <td class="info-right">
              <span class="dt-label">eOR No.</span>
              <span class="eor-number">{{$eor}}</span>
            </td>
          </tr>
        </table>
      </div>

      <!-- Payor Row -->
      <div class="payor-row">
        <table>
          <tr>
            <td class="payor-left-cell">
              <div class="payor-label">Payor:</div>
              <div class="payor-value">{{$payor}}</div>
            </td>
            <td class="payor-right-cell">
              <table class="payor-right-table">
                <tr>
                  <td class="payor-right-top-cell">
                    Order of Payment No. {{$order_of_payment}}
                  </td>
                </tr>
                <tr>
                  <td class="payor-right-bottom-cell">
                    <div class="fund-label">FUND</div>
                    <div class="fund-value">{{$fund_code}}</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </div>

      <!-- Items Table -->
      <table class="items-table">
        <thead>
          <tr>
            <th>Nature of Collection</th>
            <th>Account Code</th>
            <th>Amount</th>
          </tr>
        </thead>


        <tbody>
          @foreach ($nature_collections as $collection)
          <tr>
            <td>{{ $collection['name'] }}</td>
            <td>{{ $collection['account_code'] }}</td>
            <td>{{ number_format($collection['amount'], 2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      @php
      use App\Helpers\AmountWords;
      $amountWords = AmountWords::amountToWords($amount);
      @endphp

      <!-- Amount in Words -->
      <div class="amount-words">
        <span class="amount-words-label">Amount in Words:</span>
        <span class="amount-words-value">{{ $amountWords }}</span>

      </div>

      <!-- Payment Details -->
      <div class="payment-section">
        <table>
          <tr>
            <td class="payment-left-cell">
              <div class="payment-title">Payment Details:</div>
              <div class="payment-item">
                <span class="payment-label">Mode of Payment:</span> {{$mode_payment}}
              </div>
              <div class="payment-item">
                <span class="payment-label">Transaction No.:</span> {{$transaction_no}}
              </div>
              <div class="payment-item">
                <span class="payment-label">Transaction Date:</span> {{$transaction_date}}
              </div>
              <div class="payment-item">
                <span class="payment-label">Location:</span> {{$location}}
              </div>
              <div class="payment-item">
                <span class="payment-label">Location Code:</span> {{$location_code}}
              </div>
            </td>
            <td class="payment-right-cell">
              <div class="qr-code">
                <img src="data:image/png;base64,{!! base64_encode(QrCode::format('png')
                ->size(120)
                ->errorCorrection('H')
                ->merge(public_path('images/cleanLogo.png'), 0.2, true)
                ->generate($url)) !!}" alt="QR Code">
              </div>
            </td>
          </tr>
        </table>
      </div>
    </div>
    <div class="center tiny" style="margin-top: 5px; font-style: italic">
      This is an electronically generated report, hence does not require a
      signature.
    </div>
  </div>
</body>

</html>