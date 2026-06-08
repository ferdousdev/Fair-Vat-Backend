<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mushak - 6.5 Invoice</title>
  <style>
    /* Screen/base styles */
    html, body { background: #fff; }
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      color: #000;
      font-size: 13px; /* screen size */
    }

    .page {
      /* width: 210mm;                 screen preview width */
      box-sizing: border-box;
      margin: 0 auto;
      /* padding: 12mm 18mm 14mm;      screen padding only */
    }

    .header {
      position: relative;
      padding-top: 1.5mm;
      padding-bottom: 2mm;
      text-align: center;
      line-height: 1.25;
    }
    .header .mushak { position: absolute; right: 0; top: 16px; font-weight: 700; font-size: 14px; }
    .gov-1 { font-weight: 700; font-size: 16px; }
    .gov-2 { font-weight: 700; font-size: 15px; }
    .title { font-weight: 700; margin-top: 1.5mm; font-size: 15px; }
    .note { font-size: 12px; margin-top: 1mm; }

    .registered { text-align: center; margin-top: 2mm; font-size: 13.5px; line-height: 1.45; }
    .registered b { font-weight: 700; }

    .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 9mm; margin-top: 6mm; font-size: 13px; }
    .field { margin: 2mm 0; }
    .label { font-weight: 700; }
     /* ✅ Page break rule for HTML → PDF */
    .pagebreak { page-break-after: always; }

    /* ---- Table ---- */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 5mm;
      font-size: 13px;
      table-layout: fixed; /* respect column widths */
    }
    th, td {
      border: 1px solid #000;
      padding: 6px 8px;  /* screen padding */
      vertical-align: top;
      overflow: visible;
      word-break: break-word;
    }
    th { font-weight: 700; text-align: left; }

    /* keep column sum < 100% for safety */
    .col-sl  { width: 7%;  text-align: center; }
    .col-desc{ width: 48%; }             /* wraps */
    .col-qty { width: 10%; text-align: center; white-space: nowrap; }
    .col-val { width: 16%; text-align: right;  white-space: nowrap; }
    .col-cmt { width: 11%; text-align: left;   white-space: nowrap; }

    .subhead td { font-weight: 700; text-align: center !important; }
    .total-row td { font-weight: 700; }
    .total-label { text-align: center; }

    /* -------- PDF MODE (only while generating the PDF) -------- */
    body.pdf-mode { font-size: 12px; } /* smaller to fit */
    body.pdf-mode .page {
      padding: 0;                /* margins come from html2pdf */
      width: 184mm;              /* content width fits A4 minus margins */
      margin: 0;
    }
    body.pdf-mode .header { padding-top: 1mm; padding-bottom: 1.5mm; line-height: 1.22; }
    body.pdf-mode .header .mushak { right: 4mm; } /* nudge inward */
    body.pdf-mode .title { margin-top: 1mm; }
    body.pdf-mode .registered { margin-top: 1.5mm; line-height: 1.4; }
    body.pdf-mode .row-2 { gap: 8mm; margin-top: 5mm; font-size: 12.5px; }
    body.pdf-mode table { margin-top: 4mm; font-size: 12.5px; }
    body.pdf-mode th, body.pdf-mode td { padding: 5px 7px; } /* tighter cells */
    body.pdf-mode .signature { margin-top: 9mm; }
    body.pdf-mode .bottom { margin-top: 11mm; line-height: 1.95; }
  </style>
</head>

<body>
  <div class="page" id="invoice">
    
    <div class="header" style="margin-top: 20px;">
      <div class="title">"ছক - ক"</div>
      <div class="title">যেই ইউনিটের অনুকূলে কেন্দ্রীয় নিবন্ধন গ্রহণ করা হয়েছে সেই ইউনিট হইতে বিক্রয় ইউনিটে স্থানান্তরিত অণ্য বিবরণী</div>
      <div class="title">[বিধি ৭ দ্রষ্টব্য]</div>
    </div>

    <table>
      <thead>
        <tr>
            <th>ক্রমিক</th>
            <th>কেন্দ্রীয় নিবন্ধিত ব্যক্তির নাম ও বিআইএন</th>
            <th width="18%">পণ্য প্রেরণকারী ইউনিটের নাম ও ঠিকানা</th>
            <th width="18%">পণ্য গ্রহণকারী ইউনিটের নাম ও ঠিকানা</th>
            <th>চালানপত্র বইয়ের নম্বর ও তারিখ</th>
            <th>স্থানান্তরিত চালান ৬.৫ এর নম্বর ও তারিখ</th>
            <th>পণ্যের বিবরণ</th>
            <th>পরিমাণ</th>
            <th>কর ব্যতীত মূল্য (টাকা)</th>
            <th>প্রযোজ্য করের পরিমাণ </th>
        </tr>
        <tr class="subhead">
          <td>1</td><td>2</td><td>3</td><td>4</td><td>5</td>
            <td>6</td><td>7</td><td>8</td><td>9</td><td>10</td>
        </tr>
      </thead>
      <tbody>
        @php
            
            $totalPrice = 0;
            $totalQty = 0;
            $totalVat = 0;
            $i = 0;
        @endphp
        @foreach ($transfers as $item) 
        @php
            $i++;
            $product_id = $item->product_id;
            $productChanged = true;
            $totalPrice += ($item->price * $item->qty);
            $totalQty += $item->qty;
            $totalVat += ($item->price*15/100);
        @endphp       
        <tr>
            <td style="text-align:center;">{{ $i }}</td>
            <td style="text-align:left;">{{ $item->transfer->fromBranch->company->name }}<br>BIN: {{ $item->transfer->fromBranch->company->company_bin }}</td>
            <td style="text-align:left;">{{ $item->transfer->fromBranch->name }}<br>Address: {{ $item->transfer->fromBranch->address }}</td>
            <td style="text-align:left;">{{ $item->transfer->toBranch->name }}<br>Address: {{ $item->transfer->toBranch->address }}</td>
            <td style="text-align:center;">N/A</td>
            <td style="text-align:left;">{{ $item->transfer->transfer_no }} <br> {{ date("d-M-Y", strtotime($item->transfer->created_at)) }}</td>
            
            <td style="text-align:left;">{{ $item->itemInfo->title }}<br>SKU: {{ $item->itemInfo->sku }}</td>
            
            
            <td style="text-align:center;">{{ $item->qty }}</td>
            <td style="text-align:right;">{{ number_format($item->price) }}</td>
            <td style="text-align:right;">{{ number_format($item->price*15/100) }}</td>
        </tr>
        @if ($product_id != $item->product_id)
            <tr class="total-row">
                <td colspan="6" class="total-label" style="text-align:right;">Total</td>
                <td style="text-align: center;">{{ $totalQty }}</td>
                <td style="text-align:right;">{{ number_format($totalPrice) }}</td>
                <td style="text-align:right;">{{ number_format(num: $totalVat) }}</td>
            </tr>
        @endif
        @endforeach
        
        
      </tbody>
    </table>

    <div style="margin-top: 20px;" class="signature">Signature of Organization Officer-in-Charge:</div>
    <div class="bottom">
        <br />
      <div><b>Name and Designation:</b></div>
      <br />
      <div><b>Mobile Number:</b></div>
    </div>
  </div>

</body>
</html>