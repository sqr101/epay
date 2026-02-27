<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>CTC Certificate</title>
  <style>
    /*
       * DOMPDF FIX NOTES:
       * 1. Removed height: 100% from .page, .content, and nested tables
       * 2. Removed global page-break-inside: avoid (was preventing valid breaks)
       * 3. Reduced font sizes and padding to fit content within one page
       * 4. Using auto height and letting content flow naturally
       * 5. @page margins + content must total less than 13in
       */

    @page {
      size: 8.5in 13in;
      /* Legal size */
      margin: 20px;
      /* Smaller margins to give more room */
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 7px;
      /* Reduced base font */
      background: white;
      margin: 0;
      padding: 0;
      line-height: 1.1;
      /* Tight line height */
    }

    /* 
       * .page and .content have NO fixed height.
       * Let content determine height naturally.
       */
    .page {
      width: 93%;
      background: white;
      padding: 20px;
    }

    .content {
      border: 2px solid #000;
      padding: 1px;
    }

    /* 
       * Tables: NO page-break-inside: avoid globally.
       * This was causing "no valid break found, just splitting" in dompdf.
       */
    table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    td {
      border: 1px solid #000;
      padding: 1px 2px;
      vertical-align: top;
      line-height: 1.1;
    }

    .bold {
      font-weight: bold;
    }

    .center {
      text-align: center;
    }

    .bg-cyan {
      background-color: #80ffff;
    }

    .bg-gray {
      background-color: #e0e0e0;
    }

    /* Reduced font sizes */
    .small {
      font-size: 6.5px;
    }

    .tiny {
      font-size: 6px;
    }

    .mini {
      font-size: 5.5px;
    }

    /* Checkbox - smaller */
    .checkbox {
      display: inline-block;
      width: 8px;
      height: 8px;
      border: 1px solid #000;
      vertical-align: middle;
      margin: 0 1px;
    }

    /* TIN boxes - smaller */
    .tin-box {
      display: inline-block;
      width: 9px;
      height: 10px;
      border: 1px solid #000;
      margin: 0;
      vertical-align: middle;
    }

    /* No border helper for nested table cells */
    .no-border {
      border: none !important;
    }

    /* Watermark - Official Seal */
    .watermark {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 230px;
      height: 230px;
      opacity: 0.15;
      z-index: 0;
      pointer-events: none;
      background-image: url("official-seal.jpg");
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
    }

    .page {
      position: relative;
    }

    .content {
      position: relative;
      z-index: 1;
    }
  </style>
</head>

<body>
  <div class="page">
    <div class="watermark"></div>
    <div class="content">
      <!-- Main Header -->
      <table>
        <tr>
          <td
            class="center bold"
            style="
                width: 40%;
                padding: 2px;
                font-size: 8px;
                border-right: none;
                border-left: none;
              ">
            ELECTRONIC COMMUNITY TAX CERTIFICATE
          </td>
          <td style="border-right: none; border-left: none"></td>
          <td
            class="center bold bg-cyan"
            style="width: 15%; padding: 2px; font-size: 8px">
            INDIVIDUAL
          </td>
          <td
            class="center bold"
            style="width: 40%; padding: 2px; font-size: 8px">
            {{$ctc_number??''}}
          </td>
        </tr>
      </table>

      <!-- Year, Place, Date, TIN Row -->
      <table>
        <tr>
          <td class="center small bold" style="width: 10%; padding: 1px">
            YEAR <br />
            {{Carbon\Carbon::parse($transaction_date_time)->setTimezone('Asia/Manila')->year}}
          </td>
          <td class="center small bold" style="width: 35%; padding: 1px">
            PLACE OF ISSUE (City/Mun.,Prov.) <br />
            {{$place_of_issue??''}}
          </td>
          <td class="center small bold" style="width: 15%; padding: 1px">
            DATE ISSUED<br />
            {{$date_issue??''}}
          </td>
          <td class="center" style="width: 40%; padding: 2px" rowspan="2">
            <div
              style="
                  border-bottom: 1px solid #000;
                  padding-bottom: 1px;
                  margin-bottom: 1px;
                  color: #cc0000;
                  font-weight: bold;
                  font-size: 7px;
                ">
              TAXPAYER'S COPY
            </div>
            <div class="tiny" style="margin-bottom: 1px">TIN (If Any):</div>

            @php
            // Normalize: remove all non-digits
            $rawTin = $tin ?? '';
            $digitsOnly = preg_replace('/\D/', '', $rawTin);

            // Target length: 13 boxes (adjust as needed)
            $BOXES = 13;

            // Split into array of characters
            $chars = mb_str_split($digitsOnly);

            // Pad with empty strings to fill remaining boxes
            while (count($chars) < $BOXES) {
              $chars[]='' ;
              }

              // If longer than BOXES, truncate
              $chars=array_slice($chars, 0, $BOXES);
              @endphp

              <div class="center">
              @foreach ($chars as $c)
              <span class="tin-box">{{ $c }}</span>
              @endforeach
    </div>

    </td>
    </tr>
    <tr>
      <td colspan="3" class="center small" style="padding: 1px">
        <span class="bold">NAME</span> (SURNAME) &nbsp; (FIRST) &nbsp;
        (MIDDLE)<br />
        {{$taxpayer_name??''}}
      </td>
    </tr>
    </table>

    <!-- Address and Sex -->
    <table>
      <tr>
        <td class="small bold" style="width: 60%; padding: 1px">
          ADDRESS: {{$address??''}}
        </td>

        @php
        $gender = strtoupper(trim($sex ?? ''));
        @endphp

        <td class="center small" style="width: 40%; padding: 1px">
          <span class="bold">SEX:</span>
          <span class="checkbox">{{ $gender === 'MALE' ? '✔' : '' }}</span> 1 MALE &nbsp;
          <span class="checkbox">{{ $gender === 'FEMALE' ? '✔' : '' }}</span> 2 FEMALE
        </td>

      </tr>
    </table>

    <!-- Citizenship Row -->
    <table>
      <tr>
        <td class="small bold" style="width: 30%; padding: 1px">
          CITIZENSHIP
        </td>
        <td class="tiny" style="width: 20%; padding: 1px">
          ICR NO. (If an Alien)
        </td>
        <td class="small bold" style="width: 30%; padding: 1px">
          PLACE OF BIRTH
        </td>
        <td class="small bold" style="width: 20%; padding: 1px">HEIGHT</td>
      </tr>
    </table>

    <!-- Civil Status Row -->
    <table>
      <tr>
        <td
          class="small"
          style="
                width: 45%;
                padding: 2px;
                border-right: none;
                border-left: none;
              ">
          <span class="bold">CIVIL STATUS:</span><br />

          @php
          $status = strtoupper(trim($civil_status ?? ''));
          @endphp

          <span class="tiny">
            <span class="checkbox">{{ $status === 'SINGLE' ? '✔' : '' }}</span> 1 Single &nbsp;
            <span class="checkbox">{{ $status === 'MARRIED' ? '✔' : '' }}</span> 2 Married<br />
            <span class="checkbox">{{ $status === 'WIDOW/WIDOWER' ? '✔' : '' }}</span> 3 Widow/Widower &nbsp;
            <span class="checkbox">{{ $status === 'DIVORCED' ? '✔' : '' }}</span> 4 Divorced
          </span>

        </td>
        <td style="border-right: none; border-left: none; width: 20%;"></td>
        <td class="small bold" style="width: 20%; padding: 1px">
          DATE OF BIRTH<br />
          {{$date_of_birth??''}}

        </td>
        <td class="small bold" style="width: 20%; padding: 1px">WEIGHT</td>
      </tr>
    </table>

    <!-- Profession & Tax Headers -->
    <table>
      <tr>
        <td class="small bold" style="width: 40%; padding: 1px">
          PROFESSION / OCCUPATION / BUSINESS
        </td>
        <td class="small bold" style="width: 20%; padding: 1px">
          BLOOD TYPE
        </td>
        <td class="center small bold" style="width: 20%; padding: 1px">
          TAXABLE<br />AMOUNT
        </td>
        <td class="center small bold" style="width: 20%; padding: 1px">
          COMMUNITY<br />TAX DUE
        </td>
      </tr>
    </table>

    <!-- Tax Details Table -->
    <table>
      <tr class="bg-gray">
        <td colspan="2" class="small bold" style="padding: 1px">
          A. BASIC COMMUNITY TAX
        </td>
        <td class="center small bold" style="width: 20%; padding: 1px">
          TAXABLE AMOUNT
        </td>
        <td class="center small bold" style="width: 20%; padding: 1px">
          COMMUNITY TAX DUE
        </td>
      </tr>
      <tr>
        <td colspan="2" class="tiny" style="padding: 1px">
          Voluntary or Exempted (₱1.00)
        </td>
        <td style="width: 20%; padding: 1px"></td>
        <td style="width: 20%; padding: 1px"><span>₱</span><b>{{$basic_community_tax??''}}</b></td>
      </tr>
      <tr class="bg-gray">
        <td colspan="4" class="small bold" style="padding: 1px">
          B. ADDITIONAL COMMUNITY TAX
        </td>
      </tr>
      <tr>
        <td colspan="2" class="tiny" style="padding: 1px">
          1. Gross receipts from business (₱1.00 for every ₱1,000.00)
        </td>
        <td style="width: 20%; padding: 1px"></td>
        <td style="width: 20%; padding: 1px"></td>
      </tr>
      <tr>
        <td colspan="2" class="tiny" style="padding: 1px">
          2. Salaries or income (₱1.00 for every ₱1,000.00)
        </td>
        <td style="width: 20%; padding: 1px"></td>
        <td style="width: 20%; padding: 1px"><span>₱</span><b>{{$additional_community_tax??''}}</b></td>
      </tr>
      <tr>
        <td colspan="2" class="tiny" style="padding: 1px">
          3. Income from real property (₱1.00 for every ₱1,000.00)
        </td>
        <td style="width: 20%; padding: 1px"></td>
        <td style="width: 20%; padding: 1px"></td>
      </tr>
    </table>

    <!-- Signature Section - FIXED: removed height: 100% from nested table -->
    <table>
      <tr>
        <td
          class="center small bold"
          style="
                width: 15%;
                height: 28px;
                padding: 1px;
                border-bottom: none;
                border-right: 1px solid #000;
              ">
          Right Thumb<br />Print
        </td>
        <td
          class="center small bold"
          style="
                width: 45%;
                height: 28px;
                padding: 1px;
                border-bottom: none;
                border-right: 1px solid #000;
              ">
          TAXPAYER'S SIGNATURE
        </td>
        <td style="width: 40%; padding: 0">
          <!-- Nested table: NO height: 100% - this was causing overflow -->
          <table style="margin: 0">
            <tr>
              <td
                class="center tiny bold"
                style="
                      width: 50%;
                      border: none;
                      border-right: 1px solid #000;
                      border-bottom: 1px solid #000;
                      padding: 1px;
                    ">
                TOTAL
              </td>
              <td
                class="small"
                style="
                      border: none;
                      border-bottom: 1px solid #000;
                      padding: 1px;
                    ">
                <span>₱</span><b>{{$total??''}}</b>
              </td>
            </tr>
            <tr>
              <td
                class="center tiny bold"
                style="
                      border: none;
                      border-right: 1px solid #000;
                      border-bottom: 1px solid #000;
                      padding: 1px;
                    ">
                INTEREST
              </td>
              <td
                class="small"
                style="
                      border: none;
                      border-bottom: 1px solid #000;
                      padding: 1px;
                    "></td>
            </tr>
            <tr>
              <td
                class="center tiny bold"
                style="
                      border: none;
                      border-right: 1px solid #000;
                      padding: 1px;
                    ">
                TOTAL AMOUNT PAID
              </td>
              <td class="small" style="border: none; padding: 1px"><span>₱</span><b>{{$total??''}}</b></td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td
          colspan="1"
          class="center"
          style="padding: 2px; border-top: none"></td>
        <td style="border-top: none; border-right: 1px solid #000"></td>
        <td class="tiny" style="padding: 1px">(In words) <b>{{$total_in_words??''}}</b></td>
      </tr>
    </table>

    <!-- Payment Details -->
    <table>
      <tr>
        <td
          style="
                width: 65%;
                padding: 2px;
                vertical-align: top;
                border-right: none;
              ">
          <div class="bold" style="font-size: 7px; margin-bottom: 1px">
            PAYMENT DETAILS:
          </div>
          <div class="tiny">Mode of Payment: <b>{{$mode_of_payment??''}}</b></div>
          <div class="tiny">Transaction No.: <b>{{$transaction_no??''}}</b></div>
          <div class="tiny">Transaction Date & Time: <b>{{Carbon\Carbon::parse($transaction_date_time)->format('F j, Y g:i A')}}</b></div>
          <div class="tiny">Location: <b>{{$location??''}}</b></div>
          <div class="tiny">Location Code: <b>{{$location_code??''}}</b></div>
        </td>
        <td class="" style="width: 35%; padding: 2px; border-left: none">
          <div style="text-align: center; margin-top: 2px">
            <img
              src="{{ public_path('images/cleanLogo.png') }}"
              alt="Butuan ON"
              style="
                    max-width: 60px;
                    height: auto;
                    display: flex;
                    margin: 0px auto;
                  " />
          </div>
        </td>
      </tr>
    </table>

    <!-- Footer Note -->
    <div
      class="tiny"
      style="margin: 2px 0 1px 0; padding: 1px; font-style: italic">
      This is an electronically generated report, hence does not require a
      signature.
    </div>
  </div>
  </div>
</body>

</html>