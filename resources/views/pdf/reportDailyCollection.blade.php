<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>
    Report of Daily Collection Directly Deposited to the City Government of
    Butuan's Bank Account
  </title>
  <style>
    @page {
      margin: 20px 20px 20px 20px;
    }

    * {
      font-family: DejaVu Sans, sans-serif;
      font-size: 8px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    .font-weight-700 {
      font-weight: 700;
    }

    .header-1 {
      font-size: 12px;
    }

    .transaction-table {
      border: 2px solid black;
    }

    .transaction-table td {
      border: 1px solid black;
      height: 14px;
      padding-left: 5px;
      padding-right: 5px;
    }

    .non-transaction-table td {
      border: 0px solid black !important;
    }
  </style>
</head>

<body>
  <table>
    <tr>
      <td
        align="right"
        class="header-1 font-weight-700"
        style="padding-right: 5rem !important">
        Annex B
      </td>
    </tr>
    <tr>
      <td align="center" class="header-1 font-weight-700">
        REPORT OF DAILY COLLECTION DIRECTLY DEPOSITED TO THE CITY GOVERNMENT
        OF BUTUAN'S BANK ACCOUNT
      </td>
    </tr>
    <tr>
      <td align="center" class="header-1">Date:</td>
    </tr>
  </table>
  <br />
  <table cellpadding="0" cellspacing="0">
    <tr>
      <td width="530">
        <div style="display: flex; align-items: baseline">
          <span>Entity Name:</span>
          <span style="text-decoration: underline; margin-left: 14px">
            CITY GOVERNMENT OF BUTUAN
          </span>
        </div>

        <div style="display: flex; align-items: baseline">
          <span>Fund Cluster:</span>
          <span
            style="
                border-bottom: 1px solid #000;
                display: inline-block;
                width: 100px;
              ">&nbsp;</span>
          <!-- <span>
              <div style="border-bottom: 1px solid #000; width: 100px"></div>
            </span> -->
        </div>

        <div style="display: flex; align-items: baseline">
          <span>Bank / Account Number:</span>
          <span
            style="
                border-bottom: 1px solid #000;
                display: inline-block;
                width: 100px;
              ">&nbsp;</span>
          <!-- <span>
              <div style="border-bottom: 1px solid #000; width: 100px"></div>
            </span> -->
        </div>
      </td>

      <td>
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td width="70">Report No. :</td>
            <td>
              <div
                style="flex: 1; border-bottom: 1px solid black; width: 170px">
                &nbsp;
              </div>
            </td>
          </tr>
          <tr>
            <td>Sheet No. :</td>
            <td>
              <div
                style="flex: 1; border-bottom: 1px solid black; width: 170px">
                &nbsp;
              </div>
            </td>
          </tr>
          <tr>
            <td>Date:</td>
            <td>
              <div
                style="flex: 1; border-bottom: 1px solid black; width: 170px">
                &nbsp;
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <br />

  <table class="transaction-table">
    <thead>
      <tr>
        <td class="font-weight-700" align="center" rowspan="2" colspan="2">
          Deposit
        </td>
        <td class="font-weight-700" width="80" align="center" rowspan="4">
          Payor
        </td>
        <td class="font-weight-700" width="90" align="center" rowspan="4">
          Particulars
        </td>
        <td class="font-weight-700" align="center" rowspan="1" colspan="9">
          Amount
        </td>
      </tr>
      <tr>
        <td class="font-weight-700" width="60" align="center" rowspan="3">
          Total
        </td>
        <td class="font-weight-700" align="center" colspan="8">
          Breakdown of Collections
        </td>
      </tr>
      <tr>
        <td class="font-weight-700" width="60" align="center" rowspan="2">
          Date
        </td>
        <td class="font-weight-700" width="60" align="center" rowspan="2">
          eOR/<br />
          transaction number
        </td>

        <td class="font-weight-700" align="center">
          Mayor's Permit<br />Fee
        </td>
        <td class="font-weight-700" align="center">Business Taxes</td>
        <td class="font-weight-700" align="center">
          Other Fees and
          <br />
          Charges
        </td>
        <td class="font-weight-700" align="center">
          Engineering
          <br />
          Inspection Fees
        </td>
        <td class="font-weight-700" align="center">
          Fire Safety
          <br />
          Inspection
          <br />
          Certification
        </td>
        <td class="font-weight-700" align="center">
          CENRO
          <br />
          Imposition Fees
        </td>
        <td class="font-weight-700" align="center">
          CHO Imposition <br />
          Fees
        </td>
        <td class="font-weight-700" align="center">
          Barangay <br />Clearance Fees
        </td>
      </tr>
      <tr>
        <td align="center" style="font-style: italic">Account Code</td>
        <td align="center" style="font-style: italic">Account Code</td>
        <td align="center" style="font-style: italic">Account Code</td>
        <td align="center" style="font-style: italic">Account Code</td>
        <td align="center" style="font-style: italic">Account Code</td>
        <td align="center" style="font-style: italic">Account Code</td>
        <td align="center" style="font-style: italic">Account Code</td>
        <td align="center" style="font-style: italic">Account Code</td>
      </tr>
    </thead>
    <tbody>
      @foreach ($paymentDetails as $details)
      <tr>
        <td>{{ \Carbon\Carbon::parse($details->transaction_date)->format('F d, Y') }}</td>
        <td>{{$details->eor}}</td>
        <td>{{$details->payor}}</td>
        <td></td>
        <td>{{peso($details->amount)}}</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      @endforeach

      <tr>
        <td></td>
        <td></td>
        <td></td>
        <td align="center" class="font-weight-700">Total</td>
        <td>{{peso($totalAmount)}}</td>
        <td align="right">-</td>
        <td align="right">-</td>
        <td align="right">-</td>
        <td align="right">-</td>
        <td align="right">-</td>
        <td align="right">-</td>
        <td align="right">-</td>
        <td align="right">-</td>
      </tr>
      <tr>
        <td colspan="13"></td>
      </tr>
      <tr>
        <td colspan="13"></td>
      </tr>
      <tr>
        <td colspan="5">
          <div class="font-weight-700">CERTIFICATION</div>
          <br />
          <br />
          <div style="padding-left: 10px">
            I hereby certify that the foregoing report of collections and
            deposits is true and correct.
          </div>
          <br />
          <br />
          <br />
          <table
            class="non-transaction-table"
            cellpadding="0"
            cellspacing="0">
            <tr>
              <td
                width="60%"
                align="center"
                class="font-weight-700"
                style="text-decoration: underline">
                Name and Signature
              </td>
              <td
                width="40%"
                align="right"
                style="border-bottom: 1px solid black !important"></td>
            </tr>
            <tr>
              <td align="center">Official Designation</td>
              <td align="center">Date</td>
            </tr>
          </table>
        </td>
        <td colspan="8">
          <div class="font-weight-700">VERIFICATION</div>
          <br />
          <br />
          <div style="text-align: center">
            I hereby certify that the foregoing report of collection and
            deposit has been verified and acknowledge receipt of
          </div>
          <div style="text-align: center" class="font-weight-700">
            <span style="text-decoration: underline">Php XXX.XX</span>
            <span style="margin-left: 2px">Amount in Words.</span>
          </div>
          <br />
          <br />
          <table
            class="non-transaction-table"
            cellpadding="0"
            cellspacing="0">
            <tr>
              <td
                width="60%"
                align="center"
                class="font-weight-700"
                style="text-decoration: underline">
                Name and Signature
              </td>
              <td
                width="40%"
                align="right"
                style="border-bottom: 1px solid black !important"></td>
            </tr>
            <tr>
              <td align="center">City Treasurer</td>
              <td align="center">Date</td>
            </tr>
          </table>
        </td>
      </tr>
    </tbody>
  </table>
  <div>
    <div>Instructions:</div>
    <div>
      A. The Collections Division shall prepare this report per bank account
      to record collections directly deposited/credited to the agency bank
      account as of specific date and shall be maintained by fund cluster.
    </div>
    <br />
    <div>B. It shall be accomplished as follows:</div>
    <div>1. Entity Name - name of the agency/entity</div>
    <div>
      2. Fund Cluster - fund cluster name/code in accorance with the UACS in
      which the collections and deposits are attributable to.
    </div>
    <div>
      3. Report No.-shall be numbered one series for each year as 0000-00-000
      (year-month-serial number)
    </div>
    <div>
      4. Sheet No.-page number of the report which shall be series for each
      month
    </div>
    <div>5. Date date of actual deposit, fund transfer, or transaction</div>
    <div>
      6. eOR/Transaction Confirmation Number. -eOR number generated in case of
      online payment or Transaction Confirmation Number in case of deposit /
      fund transfer
    </div>
    <div>
      7. Payor-name of the person/agency/entity/sub-collector from whom the
      amount was received
    </div>
    <div>
      8. Particulars-details or nature of the collection, this may include any
      reference number or transaction confirmation number if available
    </div>
    <div>
      9. Amount-Total Collections - the total amount of collections per proof
      of payment/deposit presented by the payor and confirmed as deposited in
      the agency's account
    </div>
    <div>
      10. Amount-Breakdown of Collections - amount per nature of collections.
      The Cash/Treasury Unit or Collecting Officer may insert additional
      columns for each nature of collections
    </div>
    <div>
      11. Sub-total (Optional) - The sub-total of amounts collected through
      the online/mobile front-end system that are directly credited to the
      amount may be disclosed to facilitate reconciliation
    </div>
    <br />
    <div>
      C. Collections shall be included in this report once the payor presented
      proof of deposit (e.g., validated deposit slip, proof of fund transfer
      or EFT) and confirmed to be deposited the agency's account. A photocopy
      of this proof should be attached to this report.
    </div>
    <br />
    <div>
      D. The report shall be certified by the Designated Officer on the last
      sheet of the report after the totals and shall be submitted to the City
      Accounting Department for booking up and bank reconciliation.
    </div>
  </div>
</body>

</html>