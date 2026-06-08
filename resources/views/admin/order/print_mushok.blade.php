<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mushak - Purchase-Sales Book (Mushok 9.2.1)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Screen/base styles */
    html, body { background: #fff; }
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      color: #000;
      font-size: 13px; /* screen size */
    }

    /* .page {
      width: 210mm;                
      box-sizing: border-box;
      margin: 0 auto;
      padding: 12mm 18mm 14mm;
    } */

    /* .page {
        width: 270mm; 
        padding: 0;
        margin: 0;
    } */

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
      font-size: 11px;
      table-layout: fixed; /* respect column widths */
    }
    th, td {
      border: 1px solid #000;
      padding: 3px 3px;  /* screen padding */
      vertical-align: top;
      overflow: visible;
      word-break: break-word;
    }
    td, th {
    vertical-align: middle !important;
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
    jsp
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
    {{-- @foreach ($reports as $item) --}}
      {{-- {{ dd($transfer) }} --}}
    
    <div class="header" style="margin-top: 20px;">
      <div class="mushak">Mushak - 6.2.1</div>
      <div class="gov-1">Government of the People's Republic of Bangladesh</div>
      <div class="gov-2">National Board of Revenue</div>
      <div class="title">Purchase-Sales Account Book</div>
      <div class="registered">
        <div><b>Name of Registered Person:</b> Fair Electronics Ltd.</div>
        <div><b>BIN of Registered Person:</b> 000930881-0303</div>
        </div>
      <div class="note">(Applicable for registered or enlisted person engaged in supply of goods or services)</div>
      <div class="note">[Rule 40(1),Clause KA] & [Rule 41,Clause KA]</div>
      <div class="note">For the Period of {{ date("d-M-Y", strtotime(request('start_date'))) }} to {{ date("d-M-Y", strtotime(request('end_date'))) }}</div>
    </div>
    <div>
        <table
            className="table table-hover table-bordered"
            >
            <thead>
                <tr>
                    <th colspan="31" class="text-center align-middle">
                        Product/Service Sales
                    </th>
                    </tr>
                    <tr>
                    <th rowspan="4" className="text-center align-middle">
                        S/L NO
                    </th>
                    <th rowspan="4" className="text-center align-middle">
                        Date
                    </th>
                    <th colspan="2" className="text-center align-middle">
                        Opening Balance of Saleable stock
                    </th>
                    <th colspan="5" className="text-center align-middle">
                        Purchase / Received Stock / Return
                    </th>
                    <th colspan="2" className="text-center align-middle">
                        Total Stock
                    </th>
                    <th colspan="3" className="text-center align-middle">
                        Supplier / Seller
                    </th>
                    <th colspan="2" className="text-center align-middle">
                        Purchase Challan or Bill of Entry Details
                    </th>
                    <th colspan="6" className="text-center align-middle">
                        Supplied Products
                    </th>
                    <th colspan="3" className="text-center align-middle">
                        Buyer/Receipent
                    </th>
                    <th colspan="2" className="text-center align-middle">
                        Description of Challans
                    </th>
                    <th colspan="2" className="text-center align-middle">
                        Branch Closing
                    </th>
                    <th rowspan="3" className="text-center align-middle">
                        References
                    </th>
                    <th rowspan="3" className="text-center align-middle">
                        Remarks
                    </th>
                    </tr>

                    <tr>
                    <th className="text-center align-middle" rowspan="3">
                        Branch Opening
                    </th>
                    <th className="text-center align-middle" rowspan="3">
                        Value
                    </th>
                    <th className="text-center align-middle"  colspan="3">
                        Purchase/ Reveived
                    </th>
                    <th className="text-center align-middle"  colspan="2">
                        Return
                    </th>

                    <th className="text-center align-middle" rowspan="2">
                        Quantity (Unit)
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Value
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Name
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Registration Number / Enlist Number / National ID Number
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Address
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Number
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Date & Time
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Description
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Sales Qty
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Transfer Qty
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Value (Without SD & VAT)
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        SD
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        VAT
                    </th>

                    <th className="text-center align-middle" rowspan="2">
                        Name
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        BIN No / Enlistment No / National ID No
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Address
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Number
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Date
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Quantity
                    </th>
                    <th className="text-center align-middle" rowspan="2">
                        Value
                    </th>
                    </tr>
                    <tr>
                    <th className="text-center align-middle">Qty Purchase</th>
                    <th>Qty Received</th>

                    <th className="text-center align-middle">Value</th>
                    <th className="text-center align-middle">Quantity</th>
                    <th className="text-center align-middle">Value</th>
                </tr>
                <tr>
                    <th className="text-center">1</th>
                    <th className="text-center">2</th>
                    <th className="text-center">3</th>
                    <th className="text-center">4</th>
                    <th className="text-center">5</th>
                    <th className="text-center">6</th>
                    <th className="text-center">7</th>
                    <th className="text-center">8</th>
                    <th className="text-center">9</th>
                    <th className="text-center">10</th>
                    <th className="text-center">11</th>
                    <th className="text-center">12</th>
                    <th className="text-center">13</th>
                    <th className="text-center">14</th>
                    <th className="text-center">15</th>
                    <th className="text-center">16</th>
                    <th className="text-center">17</th>
                    <th className="text-center">18</th>
                    <th className="text-center">19</th>
                    <th className="text-center">20</th>
                    <th className="text-center">21</th>
                    <th className="text-center">22</th>
                    <th className="text-center">23</th>
                    <th className="text-center">24</th>
                    <th className="text-center">25</th>
                    <th className="text-center">26</th>
                    <th className="text-center">27</th>
                    {{-- <th className="text-center">28</th> --}}
                    {{-- <th className="text-center">29</th>
                    <th className="text-center">30</th>
                    <th className="text-center">31</th> --}}
                </tr>
            </thead>
            <tbody>
                @if (!empty($reports))
                @php
                    $i = 0;
                    @endphp
                    @foreach ($reports as $item)
                    @php
                        $i++;
                    @endphp
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ date("d-M-Y", strtotime($item->created_at)) }}</td>
                        <th> {{ $item->branch_opening }}</th>
                        <th>{{$item->branch_opening * $item->average_price}}</th>
                        @if ($item->type == "credit")
                            @if ($item->sales_return_qty > 0)
                                <th></th>
                                <th></th>
                                <th>-</th>
                                <th>{{$item->sales_return_qty}}</th>
                                <th>{{$item->sales_return_qty * $item->price}}</th>
                            @else
                                @if ($item->is_transfer > 0)
                                    <th>-</th>
                                    <th>{{$item->qty}}</th>
                                @else

                                    <th>{{$item->qty}}</th>
                                    <th>-</th>
                                @endif                           

                                <th>{{$item->qty * $item->price}}</th>
                                <th></th>
                                <th></th>

                            @endif
                            @if ($item->nature == "OpeningStock")
                                <th>{{ $item->branch_opening }}</th>
                            @else
                                <th>{{ $item->qty + $item->branch_opening }}</th>
                            @endif

                            @if ($item->average_price == 0)
                                <th>{{ $item->qty *  $item->price }}</th>
                            @else 
                                <th>{{ $item->qty *  $item->average_price }}</th>
                            @endif
                        @else
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th> {{ $item->branch_opening }}</th>
                            <th>{{$item->branch_opening * $item->average_price}}</th>
                        @endif

                        @if ($item->type == "credit")
                            @if ($item->sales_return_qty > 0)
                                <th>{{$item->sales?->customer?->name}}</th>
                                <th>{{$item->sales?->customer?->nid}}</th>
                                <th>{{$item->sales?->customer?->address}}</th>
                            @else
                                @if ($item->is_transfer == 1 || $item->nature == "Transfer")
                                    
                                    <th>{{$item->transfer?->fromBranch?->name}}</th>
                                    <th>-</th>
                                    <th>{{$item->transfer?->fromBranch?->address}}</th>
                                @else
                                    <th>{{$item->purchase?->vendor?->name}}</th>
                                    <th>{{$item->purchase?->vendor?->vendor_bin}}</th>
                                    <th>{{$item->purchase?->vendor?->contact_address}}</th>
                                    
                                @endif                           

                                {{-- <th>{{$item->qty * $item->price}}</th>
                                <th></th>
                                <th></th> --}}

                            @endif
                            <th>{{$item->purchase?->challan_no}}</th>
                            <th>{{$item->purchase?->challan_date}}</th>
                            <th>{{$item->info?->sku}}</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>-</th>
                            
                        @else
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>{{$item->info?->sku}}</th>
                            @if ($item->is_transer == 1)
                                <th>-</th>
                                <th>{{$item->qty}}</th>
                            @else
                                <th>{{$item->qty}}</th>
                                <th>-</th>
                            @endif

                            <th>{{$item->qty * $item->price}}</th>
                            <th>{{$item->sd_amount}}</th>
                            <th>{{$item->vat_amount}}</th>


                            @if ($item->is_transfer  == 1)
                                    
                                <th>{{$item->transfer?->toBranch?->name}}</th>
                                <th>-</th>
                                <th>{{$item->transfer?->toBranch?->address}}</th>
                            @else
                                <th>{{$item->sales?->customer?->name}}</th>
                                <th>{{$item->sales?->customer?->nid}}</th>
                                <th>{{$item->sales?->customer?->address}}</th>
                            @endif  
                            <th>{{ !empty($item->sales)? $item->sales?->sales_no : $item->purchase?->challan_no}}</th>
                            <td>{{ date("d-M-Y", strtotime($item->created_at)) }}</td>
                        @endif
                        <th>{{$item->branch_closing}}</th>
                        @if ($item->branch_closing == 0)
                            <th>{{$item->branch_closing * $item->price}}</th>
                        @else
                            <th>{{$item->branch_closing * $item->average_price}}</th>
                        @endif
                        
                        @if ($item->type == "credit")
                            <th>{{$item->finished?->goods_no}}</th>
                        @else
                            <th>{{$item->sales?->sales_no}}</th>
                        @endif
                        <th>{{$item->nature !=""? $item->nature:$item->purchaseReturn?->return_no." - Debit Note"}}</th>
                    </tr>
                        
                    @endforeach
                    @else
                    <tr>
                        <th colspan="31">No data found</th>
                    </tr>
                    @endif
            </tbody>
        </table>
    </div>
    {{-- <div class="pagebreak"></div> --}}
     {{-- @if (!$loop->last)
        <div class="pagebreak"></div>
    @endif --}}
    {{-- @endforeach --}}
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