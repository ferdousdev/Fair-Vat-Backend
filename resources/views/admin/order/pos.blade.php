<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{$sales->sales_no}}</title>
    <style>
        @page {
            margin: 0;
            size: 100mm 297mm;
            /* Increased from 80mm to 100mm */
        }

        body {
            font-family: 'Courier New', monospace;
            font-size: 10pt;
            /* Slightly increased from 9pt */
            line-height: 1.4;
            /* Slightly increased from 1.3 */
            margin: 0;
            padding: 3mm;
            /* Increased from 2mm */
            width: 94mm;
            /* Increased from 76mm to 94mm */
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .invoice-header,
        .content-row {
            margin-bottom: 3mm;
        }

        /* Increased from 2mm */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            /* Slightly increased from 8pt */
        }

        th,
        td {
            border-top: 0.5pt dashed #000;
            border-bottom: 0.5pt dashed #000;
            padding: 1.5mm 1mm;
            /* Increased padding and added horizontal padding */
            text-align: left;
        }

        .total-row {
            font-weight: bold;
        }

        .signature-line,
        .qr-line {
            margin-top: 3mm;
            /* Increased from 2mm */
            border-top: 0.5pt solid #000;
            padding-top: 1.5mm;
            /* Increased from 1mm */
        }

        .qr-code {
            width: 25mm;
            /* Increased from 20mm */
            height: 25mm;
            /* Increased from 20mm */
            display: block;
            margin: 3mm auto;
            /* Increased from 2mm */
        }

        .compact {
            margin: 0;
            padding: 0;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="invoice-header center">
        <div class="bold">Government of the People's Republic of Bangladesh</div>
        <div>National Board of Revenue</div>
        <div class="bold">Tax Invoice</div>
        <div class="compact">[See clauses (GA) and (CHA) of Sub-Rule (1) of Rule 40]</div>
        <div>[Mushak 6.3]</div>
    </div>

    <div class="signature-line"></div>

    <div class="content-row compact">
        <div><strong>Name:</strong> {{ $sales->company->name }}</div>
        <div><strong>BIN:</strong> {{ $sales->company->company_bin }}</div>
        <div><strong>Address:</strong> {{ $sales->company->contact_address }}</div>
        <div><strong>Challan Issuing Address:</strong> {{ $sales->branch->address }}</div>
    </div>

    <div class="signature-line"></div>

    <div class="content-row compact">
        <div><strong>Name of Purchaser:</strong> {{$sales->customer_name}}</div>
        <div><strong>BIN:</strong> {{$sales->customer->bin}}</div>
        <div><strong>Address:</strong> {{$sales->customer_address}}</div>
        <div><strong>Destination:</strong> {{$sales->shipping_address}}</div>
    </div>

    <div class="signature-line"></div>

    <div class="content-row compact">
        <div><strong>Challan No:</strong> {{$sales->sales_no}}</div>
        <div><strong>Ref No:</strong> {{$sales->reference_no}}</div>
        <div><strong>Date:</strong> {{date('d M Y', strtotime($sales->created_at))}} | <strong>Time:</strong> {{
            date('h:i A', strtotime($sales->created_at)) }}</div>
    </div>

    <div class="signature-line"></div>

    <?php 
    $totalPrice = 0;
    $totalQuantity = 0;
    $totalVatAmount = 0;
    $totalWithVat = 0;
    ?>
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit Value</th>
                <th>VAT Amount</th>
                <th>Total(with vat)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales->salesItems as $item)
            <?php
            $itemTotal = ceil($item->price * $item->qty);
            $totalPrice += $itemTotal;
            $totalQuantity += $item->qty;
            $totalVatAmount +=  ceil($item->vat_amount);
            $itemTotalWithVat =  ceil($itemTotal + $item->vat_amount);
            $totalWithVat += ceil($itemTotalWithVat);
            ?>
            <tr>
                <td>{{ $item->itemInfo->title }}</td>
                <td class="text-right">{{ $item->qty }}</td>
                <td class="text-right">{{ number_format($item->price, 2) }}</td>
                <td class="text-right">{{ number_format($item->vat_amount, 2) }}</td>
                <td class="text-right">{{ number_format($itemTotalWithVat, 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">Subtotal (unit value)</td>
                <td class="text-right">{{ number_format(ceil($totalPrice), 2) }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-right">Total VAT</td>
                <td class="text-right">{{ number_format(ceil($totalVatAmount), 2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="text-right">Grand Total (Value Inc. Duty & Tax)</td>
                <td class="text-right">{{ number_format(ceil($totalWithVat), 2) }}</td>
            </tr>
        </tbody>
    </table>

    @php
    use NumberToWords\NumberToWords;

    $numberToWords = new NumberToWords();
    $numberTransformer = $numberToWords->getNumberTransformer('en');

    $totalWithVatInWords = ucfirst($numberTransformer->toWords($totalWithVat)) . ' Taka Only';
    $totalQcy = ucfirst($numberTransformer->toWords($totalQuantity)) . ' Piece Only';
    @endphp

    <div class="content-row compact">
        <div><strong>Amount in Words:</strong> {{ $totalWithVatInWords }}</div>
    </div>

    <div class="signature-line center">
        {{-- <img src="{{ public_path('images/qr.png') }}" alt="QR Code" class="qr-code"> --}}
        <div>Thank You</div>
    </div>
</body>

</html>