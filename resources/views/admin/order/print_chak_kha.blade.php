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
      font-size: 11px;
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
      <div class="title">"ছক - খ"</div>
      <div class="title">যেই ইউনিটের অনুকূলে কেন্দ্রীয় নিবন্ধন গ্রহণ করা হয়েছে সেই ইউনিট হইতে বা বিক্রয় ইউনিটে হইতে পণ্য/সেবা সরবরাহ ও রাজস্ব বিবরণী</div>
      <div class="title">[বিধি ৭ দ্রষ্টব্য]</div>
    </div>

    <table>
      {{-- <thead> --}}
        <tr>
            <th rowspan="2">ক্রমিক</th>
            <th rowspan="2">কেন্দ্রীয় নিবন্ধিত ব্যক্তির নাম ও বিআইএন</th>
            <th rowspan="2" width="18%">পণ্য প্রেরণকারী কেন্দ্রীয় ইউনিটের নাম ও ঠিকানা</th>
            <th rowspan="2" width="18%">পণ্য গ্রহীতা ইউনিটের নাম ও ঠিকানা</th>
            <th rowspan="2">চালানপত্র বইয়ের নম্বর ও তারিখ</th>
            <th rowspan="2">কর চালানপত্র ফরম "মুসক ৬.৩" নম্বর ও তারিখ</th>
            <th rowspan="2">পণ্যের বিবরণ</th>
            <th rowspan="2">পরিমাণ</th>
            <th rowspan="2">কর ব্যতীত মূল্য (টাকা)</th>
            <th colspan="4" style="text-align: center;">প্রযোজ্য করের পরিমাণ </th>
        </tr>
        <tr>
            <td style="text-align: center;">মুশক</td>
            <td style="text-align: center;">এসডি</td>
            <td style="text-align: center;">সুনির্দিষ্ট কর</td>
            <td style="text-align: center;">মোট</td>
        </tr>
        <tr class="subhead">
          <td>1</td><td>2</td><td>3</td><td>4</td><td>5</td>
            <td>6</td><td>7</td><td>8</td><td>9</td><td>10</td><td>11</td><td>12</td><td>13</td>
        </tr>
      {{-- </thead> --}}
      <tbody>
        @php
            
            $totalPrice = 0;
            $totalQty = 0;
            $totalVat = 0;
            $i = 0;
        @endphp
        @foreach ($sales as $item) 
        @php
            $totalPrice += ($item->total_price);
            $totalQty += $item->qty;
            $totalVat += ($item->vat_amount);
            $i++;
        @endphp       
        <tr>
            <td style="text-align:center;">{{ $i }}</td>
            <td style="text-align:left;">{{ $conpanyInfo->company->name }}<br>BIN: {{ $conpanyInfo->company->company_bin }}</td>
            <td style="text-align:left;">{{ "FEL-KANCHON WAREHOUSE (CE)" }}<br>Address: {{ "Village-Nalpathor,Ward-07,Pourashava-Kanchan,Upazilla-Rupganj,Dist-Narayanganj-1460,Bangladesh" }}</td>
            <td style="text-align:left;">{{ $item->sales->branch->name }}<br>Address: {{ $item->sales->branch->address }}</td>
            <td style="text-align:left;">N/A</td>
            <td style="text-align:left;">{{ $item->sales->sales_no }} <br> {{ date("d-M-Y", strtotime($item->sales->created_at)) }}</td>
            
            <td style="text-align:left;">{{ $item->itemInfo->title }}<br>SKU: {{ $item->itemInfo->sku }}</td>
            
            
            <td style="text-align:center;">{{ $item->qty }}</td>
            <td style="text-align:right;">{{ number_format($item->price) }}</td>
            <td style="text-align:right;">{{ number_format($item->vat_amount) }}</td>
            <td style="text-align:right;">0</td>
            <td style="text-align:right;">0</td>
            <td style="text-align:right;">{{ number_format($item->vat_amount) }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
          <td colspan="7" class="total-label" style="text-align:right;">Total</td>
          <td style="text-align: center;">{{ $totalQty }}</td>
          <td style="text-align:right;">{{ number_format($totalPrice) }}</td>
          <td style="text-align:right;">{{ number_format($totalVat) }}</td>
          <td style="text-align:right;">0</td>
          <td style="text-align:right;">0</td>
          <td style="text-align:right;">{{ number_format($totalVat) }}</td>
        </tr>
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

  <script>
    // function loadHtml2Pdf() {
    //   return new Promise((resolve, reject) => {
    //     const s1 = document.createElement('script');
    //     s1.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js';
    //     s1.onload = () => resolve();
    //     s1.onerror = () => {
    //       const s2 = document.createElement('script');
    //       s2.src = 'https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js';
    //       s2.onload = () => resolve();
    //       s2.onerror = () => reject(new Error('Failed to load html2pdf'));
    //       document.head.appendChild(s2);
    //     };
    //     document.head.appendChild(s1);
    //   });
    // }

    // async function generateAndOpenPDF() {
    //   document.body.classList.add('pdf-mode');  // enable PDF-only tweaks

    //   if (document.fonts && document.fonts.ready) { try { await document.fonts.ready; } catch(_) {} }
    //   await new Promise(r => requestAnimationFrame(r));

    //   const el = document.getElementById('invoice');

    //   const opt = {
    //     margin: [12, 12, 12, 12],   // mm (content width = 210-24 = 186mm)
    //     filename: 'Mushak-6.5.pdf',
    //     image: { type: 'jpeg', quality: 0.98 },
    //     html2canvas: {
    //       scale: 2,
    //       useCORS: true,
    //       letterRendering: true,
    //       backgroundColor: '#ffffff',
    //       scrollX: 0,
    //       scrollY: 0,
    //       windowWidth: Math.max(document.documentElement.scrollWidth, el.scrollWidth, 1200),
    //       windowHeight: Math.max(document.documentElement.scrollHeight, el.scrollHeight, 1600)
    //     },
    //     jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
    //     pagebreak: { mode: ['css','avoid-all'], avoid: ['tr','td','.no-break'] }
    //   };

    //   const pdf = await window.html2pdf().set(opt).from(el).toPdf().get('pdf');
    //   const url = pdf.output('bloburl');
    //   window.location.replace(url);
    //   setTimeout(() => URL.revokeObjectURL(url), 60000);
    // }

    // (async () => {
    //   try {
    //     await loadHtml2Pdf();
    //     await generateAndOpenPDF();
    //   } catch (e) {
    //     console.error(e);
    //     document.body.classList.remove('pdf-mode');
    //     alert('Could not open PDF automatically. Use your browser Print → Save as PDF.');
    //   }
    // })();
  </script>
</body>
</html>