<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Invoice</title>
  <style>
   :root {
--brand: #1f4f8b;
--accent: #3f8efc;
--text: #1f2937;
--muted: #6b7280;
--line: #dbe4f0;
--bg: #ffffff;
--white: #ffffff;
--ok: #067647;
}

* { box-sizing: border-box; }

body {
margin: 0;
padding: 0;
font-family: "Segoe UI", Tahoma, Arial, sans-serif;
color: var(--text);
background: #fff;
}

/* A4 PAGE */
.sheet {
width: 210mm;
height: 297mm;
margin: auto;
overflow: hidden;
background: #fff;
}

/* EACH INVOICE */
.invoice-copy {
height: 48%;
border: 1px solid var(--line);
overflow: hidden;
padding: 0;
margin: 0;
}

/* CONTENT */
.content {
padding: 6px;
}

/* HEADER */
.top-row {
display: grid;
grid-template-columns: 1.2fr .8fr;
gap: 6px;
margin-bottom: 4px;
align-items: center;
}

.logo-wrap {
display: flex;
align-items: center;
gap: 6px;
}

.logo {
width: 40px;
height: 40px;
object-fit: contain;
border-radius: 50%;
}

.company-name {
font-size: 14px;
font-weight: 700;
color: var(--brand);
margin: 0;
}

.small {
font-size: 9px;
color: var(--muted);
line-height: 1.3;
margin: 0;
}

/* META BOX */
.meta {
border: 1px solid var(--line);
padding: 6px;
background: #fafcff;
}

.meta p {
display: flex;
justify-content: space-between;
font-size: 9px;
margin: 0 0 3px;
}

/* BILL */
.bill-grid {
margin-bottom: 4px;
}

.bill-box {
border: 1px solid var(--line);
padding: 6px;
}

.bill-title {
font-size: 9px;
color: var(--muted);
margin-bottom: 3px;
}

.bill-name {
font-size: 11px;
font-weight: 700;
}

/* TABLE */
table {
width: 100%;
border-collapse: collapse;
margin-bottom: 4px;
}

th, td {
border: 1px solid var(--line);
padding: 3px;
font-size: 9px;
}

th {
background: #f5f8fe;
font-weight: 700;
}

.right { text-align: right; }

/* TOTAL */
.totals-table td {
padding: 4px;
font-size: 9px;
}

/* TEXT */
.amount-words,
.terms-box {
font-size: 9px;
margin-top: 4px;
}

.terms-box ul {
margin: 4px 0 0;
padding-left: 12px;
}

/* SIGNATURE */
.signatures-row {
margin-top: 6px;
display: flex;
justify-content: space-between;
}

.signature-line {
border-bottom: 1px solid #000;
width: 80%;
margin: 8px auto 0;
}

/* CUT LINE */
.cut-line {
border-top: 2px dashed #999;
margin: 3px 0;
}

/* TITLE */
.invoice-center-title {
text-align: center;
font-size: 14px;
font-weight: 700;
margin-bottom: 4px;
}

/* BUTTON */
.actions {
text-align: center;
margin: 6px 0;
}

.btn-print {
padding: 6px 14px;
font-size: 11px;
border: none;
background: var(--brand);
color: #fff;
cursor: pointer;
}

/* PRINT */
@page {
size: A4;
margin: 0;
}

@media print {
body {
margin: 0;
padding: 0;
}

.sheet {
width: 210mm;
height: 297mm;
}

.invoice-copy {
height: 48%;
page-break-inside: avoid;
}

.actions {
display: none;
}
}

  </style>
</head>
<body>
@php
  // Small helpers for invoice presentation.
  function calcDurationText($start, $end) {
    $ts1 = strtotime($start ?? '');
    $ts2 = strtotime($end ?? '');
    if (!$ts1 || !$ts2) {
      return '';
    }
    $days = abs($ts2 - $ts1) / 86400;
    $months = (int) round($days / 30);
    if ($months < 1) {
      $months = 1;
    }
    return $months . ' Month' . ($months === 1 ? '' : 's');
  }

  function numberToWordsIndian($number) {
    $number = (int) $number;
    if ($number === 0) return 'Zero';

    $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
    $teens = ['', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    $twoDigits = function ($n) use ($ones, $teens, $tens) {
      $n = (int) $n;
      if ($n < 10) return $ones[$n];
      if ($n < 20) return $teens[$n - 10];
      $t = (int) floor($n / 10);
      $r = $n % 10;
      return $tens[$t] . ($r ? ' ' . $ones[$r] : '');
    };

    $parts = [];
    $crore = (int) floor($number / 10000000);
    $number = $number % 10000000;
    if ($crore) {
      $parts[] = $twoDigits(min($crore, 99)) . ' Crore';
    }

    $lakh = (int) floor($number / 100000);
    $number = $number % 100000;
    if ($lakh) {
      $parts[] = $twoDigits(min($lakh, 99)) . ' Lakh';
    }

    $thousand = (int) floor($number / 1000);
    $number = $number % 1000;
    if ($thousand) {
      $parts[] = $twoDigits(min($thousand, 99)) . ' Thousand';
    }

    $hundred = (int) floor($number / 100);
    $number = $number % 100;
    if ($hundred) {
      $parts[] = $ones[$hundred] . ' Hundred';
    }

    if ($number) {
      $parts[] = $twoDigits($number);
    }

    return trim(implode(' ', $parts));
  }

  $invoiceNo = 'ATF/' . date('Y', strtotime($subscription_detail->created_at ?? 'now')) . '/' . str_pad((string)($subscription_detail->id ?? 0), 3, '0', STR_PAD_LEFT);
  $issueDate = isset($subscription_detail->created_at) ? date('d-m-Y', strtotime($subscription_detail->created_at)) : date('d-m-Y');
  $memberName = trim(($subscription_detail->user->first_name ?? '').' '.($subscription_detail->user->last_name ?? ''));
  $memberName = $subscription_detail->company_name ?? ($memberName !== '' ? $memberName : 'Customer');
  $phone = $subscription_detail->user->phone_number ?? '';
  $email = $subscription_detail->user->email ?? '';
  $branchTitle = is_object($gym_data) ? ($gym_data->title ?? '') : (($gym_data['title'] ?? '') ?: '');
  $branchAddress = is_object($gym_data) ? ($gym_data->address ?? '') : (($gym_data['address'] ?? '') ?: '');
  $branchEmail = is_object($gym_data) ? ($gym_data->email ?? '') : (($gym_data['email'] ?? '') ?: '');
  $gymMobile = is_object($gym_data) ? ($gym_data->mobile ?? '') : (($gym_data['mobile'] ?? '') ?: '');
  $gymEmail = $branchEmail;
  $packageName = trim(($subscription_detail->package->name ?? 'Package').' '.($subscription_detail->package->duration ?? '').' '.($subscription_detail->package->duration_unit ?? ''));
  $pd = $subscription_detail->package_data ?? [];
  $main = (is_array($pd) && isset($pd['main']) && is_array($pd['main'])) ? $pd['main'] : [];
  $pt = (is_array($pd) && isset($pd['pt']) && is_array($pd['pt'])) ? $pd['pt'] : [];
  $extraClass = (is_array($pd) && isset($pd['extra_class']) && is_array($pd['extra_class'])) ? $pd['extra_class'] : [];
  $otherService = (is_array($pd) && isset($pd['other_service']) && is_array($pd['other_service'])) ? $pd['other_service'] : [];

  $mainFull = (float)($main['full_price'] ?? ($subscription_detail->package_amount ?? 0));
  $mainSettle = (float)($main['settlement_amount'] ?? ($subscription_detail->settlement_amount ?? 0));
  $mainLabel = trim((string)($main['label'] ?? $packageName));

  $ptFull = (float)($pt['full_price'] ?? 0);
  $ptSettle = (float)($pt['settlement_amount'] ?? 0);
  $ptLabel = trim((string)($pt['label'] ?? ''));

  $extraFull = (float)($extraClass['full_price'] ?? 0);
  $extraSettle = (float)($extraClass['settlement_amount'] ?? 0);
  $extraLabel = trim((string)($extraClass['label'] ?? ''));

  $otherFull = (float)($otherService['full_price'] ?? 0);
  $otherSettle = (float)($otherService['settlement_amount'] ?? 0);
  $otherLabel = trim((string)($otherService['label'] ?? ''));

  $grandTotal = (float)($subscription_detail->settlement_amount ?? $subscription_detail->grand_total ?? 0);
  $cgstPercent = (float)($subscription_detail->cgst ?? 0);
  $sgstPercent = (float)($subscription_detail->sgst ?? 0);
  // Fallback to common rates used in your screenshot template.
  if ($cgstPercent <= 0 && $sgstPercent <= 0) {
    $cgstPercent = 2.5;
    $sgstPercent = 2.5;
  }

  $taxRateTotal = $cgstPercent + $sgstPercent;
  $taxableAmount = ($grandTotal > 0 && $taxRateTotal > 0)
    ? round($grandTotal / (1 + ($taxRateTotal / 100)), 2)
    : round($grandTotal, 2);

  $cgstAmount = round($taxableAmount * ($cgstPercent / 100), 2);
  $sgstAmount = round($taxableAmount * ($sgstPercent / 100), 2);

  // Invoice discount is derived from (Full - Settled) per service line.
  $discountAmount =
    max(
      0,
      ($mainFull - $mainSettle) +
      ($ptFull - $ptSettle) +
      ($extraFull - $extraSettle) +
      ($otherFull - $otherSettle)
    );

  $amountPaid = 0;
  foreach ($transaction_detail as $tx) { $amountPaid += (float)$tx->amount; }
  $remaining = $grandTotal - $amountPaid;

  // Service row values (start/end + duration + amount).
  $mainStart = !empty($main['start_date']) ? date('d-m-Y', strtotime($main['start_date'])) : '';
  $mainEnd = !empty($main['end_date']) ? date('d-m-Y', strtotime($main['end_date'])) : '';
  $ptStart = !empty($pt['start_date']) ? date('d-m-Y', strtotime($pt['start_date'])) : '';
  $ptEnd = !empty($pt['end_date']) ? date('d-m-Y', strtotime($pt['end_date'])) : '';
  $extraStart = !empty($extraClass['start_date']) ? date('d-m-Y', strtotime($extraClass['start_date'])) : '';
  $extraEnd = !empty($extraClass['end_date']) ? date('d-m-Y', strtotime($extraClass['end_date'])) : '';
  $otherStart = !empty($otherService['start_date']) ? date('d-m-Y', strtotime($otherService['start_date'])) : '';
  $otherEnd = !empty($otherService['end_date']) ? date('d-m-Y', strtotime($otherService['end_date'])) : '';

  $mainDuration = calcDurationText($main['start_date'] ?? null, $main['end_date'] ?? null) ?: '1 Month';
  $ptDuration = calcDurationText($pt['start_date'] ?? null, $pt['end_date'] ?? null) ?: '1 Month';
  $extraDuration = calcDurationText($extraClass['start_date'] ?? null, $extraClass['end_date'] ?? null) ?: '1 Month';
  $otherDuration = calcDurationText($otherService['start_date'] ?? null, $otherService['end_date'] ?? null) ?: '1 Month';

    $services = [];

// MAIN PACKAGE
if($mainSettle > 0){
$services[] = [
'name' => $mainLabel !== '' ? $mainLabel : ($subscription_detail->package->name ?? 'Main Gym Package'),
'duration' => $mainDuration,
'start' => $mainStart,
'end' => $mainEnd,
'amount' => $mainSettle,
];
}

// PT PACKAGE
if($ptSettle > 0){
$services[] = [
'name' => $ptLabel !== '' ? $ptLabel : 'Personal Training (PT)',
'duration' => $ptDuration,
'start' => $ptStart,
'end' => $ptEnd,
'amount' => $ptSettle,
];
}

// EXTRA CLASS
if($extraSettle > 0){
$services[] = [
'name' => $extraLabel !== '' ? $extraLabel : 'Extra Classes (Yoga / Zumba / HIIT)',
'duration' => $extraDuration,
'start' => $extraStart,
'end' => $extraEnd,
'amount' => $extraSettle,
];
}

// OTHER SERVICE
if($otherSettle > 0){
$services[] = [
'name' => $otherLabel !== '' ? $otherLabel : 'Other Services / Packages',
'duration' => $otherDuration,
'start' => $otherStart,
'end' => $otherEnd,
'amount' => $otherSettle,
];
}


  $paymentModeLabel = $subscription_detail->payment_type ?? '';
  if (is_string($paymentModeLabel)) {
    $paymentModeLower = strtolower($paymentModeLabel);
    if (in_array($paymentModeLower, ['online', 'upi'])) {
      $paymentModeLabel = 'UPI / Cash / Card';
    } elseif (in_array($paymentModeLower, ['cash'])) {
      $paymentModeLabel = 'Cash';
    } elseif (in_array($paymentModeLower, ['card'])) {
      $paymentModeLabel = 'Card';
    } elseif ($paymentModeLabel === '') {
      $paymentModeLabel = 'UPI / Cash / Card';
    }
  } else {
    $paymentModeLabel = 'UPI / Cash / Card';
  }

  $amountInWords = numberToWordsIndian(round($grandTotal)) . ' Rupees Only';
@endphp

  <div class="sheet">
    @for ($copy = 1; $copy <= 2; $copy++)
      <section class="invoice-copy">
        <div class="content">
          <div class="top-row">
            <div>
              <div class="logo-wrap">
                <img class="logo" src="{{ url('/images/logo/logo.jpeg') }}" alt="Logo">
                <div>
                  <h1 class="company-name">ALL TIME FITNESS (6.0)</h1>
                  <p class="small">Plot: {{ $branchAddress !== '' ? $branchAddress : '-' }}</p>
                  <p class="small">Phone: {{ $gymMobile !== '' ? $gymMobile : '-' }} | Email: {{ $gymEmail !== '' ? $gymEmail : '-' }}</p>
                  <p class="small">GSTIN: {{ $subscription_detail->gst_number ?? $branch_gst_no ?? '-' }} | State Code: 21</p>
                </div>
              </div>
            </div>
            <div class="meta">
              <p><span>Invoice No.</span><span>{{ $invoiceNo }}</span></p>
              <p><span>Payment Mode</span><span>{{ $paymentModeLabel }}</span></p>
              <p><span>Invoice Date</span><span>{{ $issueDate }}</span></p>
            </div>
          </div>

          <div class="invoice-center-title">INVOICE</div>

          <div class="bill-grid">
            <div class="bill-box">
              <p class="bill-title">BILL TO</p>
              <p class="bill-name">{{ $memberName }}</p>
              <p class="small"><b>Name:</b> {{ $memberName }}</p>
              <p class="small"><b>Contact:</b> {{ $phone !== '' ? $phone : '-' }}</p>
              <p class="small"><b>Address:</b> {{ !empty($subscription_detail->address) ? $subscription_detail->address : ($branchAddress !== '' ? $branchAddress : '-') }}</p>
            </div>
          </div>

          <table class="services-table">
            <thead>
              <tr>
                <th>Sl No</th>
                <th>Service Name</th>
                <th>Duration</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th class="right">Amount (₹)</th>
              </tr>
            </thead>
            <tbody>
              @foreach($services as $i => $svc)
                <tr>
                  <td>{{ $i + 1 }}</td>
                  <td>{{ $svc['name'] }}</td>
                  <td>{{ $svc['duration'] }}</td>
                  <td>{{ $svc['start'] }}</td>
                  <td>{{ $svc['end'] }}</td>
                  <td class="right">{{ number_format((float)($svc['amount'] ?? 0), 2) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
          

          <table class="totals-table">
            <tr>
              <td>Subtotal</td>
              <td class="right">{{ number_format($taxableAmount, 2) }}</td>
            </tr>
            <tr>
              <td>Discount</td>
              <td class="right">{{ number_format($discountAmount, 2) }}</td>
            </tr>
            <tr>
              <td>Taxable Amount</td>
              <td class="right">{{ number_format($taxableAmount, 2) }}</td>
            </tr>
            <tr>
              <td>CGST ({{ $cgstPercent }}%)</td>
              <td class="right">{{ number_format($cgstAmount, 2) }}</td>
            </tr>
            <tr>
              <td>SGST ({{ $sgstPercent }}%)</td>
              <td class="right">{{ number_format($sgstAmount, 2) }}</td>
            </tr>
            <tr>
              <td style="font-weight: 700;">Grand Total</td>
              <td class="right" style="font-weight: 700;">{{ number_format($grandTotal, 2) }}</td>
            </tr>
          </table>

          <div class="amount-words">
            <b>Amount in Words:</b> {{ $amountInWords }}
          </div>

          <div class="terms-box">
            <b>Terms &amp; Conditions:</b>
            <ul>
              <li>Payments are non-refundable once the invoice is generated.</li>
              <li>Valid only for selected duration.</li>
              <li>Follow gym rules &amp; trainer guidance.</li>
            </ul>
          </div>

          <div class="signatures-row">
            <div class="signature-block">
              <b>Authorized Signature</b>
              <div class="signature-line"></div>
            </div>
            <div class="signature-block">
              <b>Client Approval</b>
              <div class="signature-line"></div>
            </div>
          </div>
        </div>
      </section>

      @if($copy === 1)
        <hr class="cut-line">
      @endif
    @endfor

    <div class="actions">
      <button class="btn-print" onclick="window.print()">Print Invoice</button>
      <button onclick="sendWhatsApp()" class="btn-print" style="background:#25D366;"> 📲 Send WhatsApp </button>
    </div>
  </div>
</body>
</html>