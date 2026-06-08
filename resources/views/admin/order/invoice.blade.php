<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.2;
            margin: 0;
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 2px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-size: 9px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            position: relative;
            padding-top: 5px;
        }

        .logo {
            width: 40px;
            height: 40px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .invoice-type {
            position: absolute;
            top: 0;
            right: 0;
            border: 1px solid black;
            padding: 2px;
        }

        .header h2,
        .header h3 {
            margin: 2px 0;
            font-size: 12px;
        }

        .header p {
            margin: 1px 0;
            font-size: 9px;
        }

        .content-section {
            margin-bottom: 10px;
        }

        .column {
            float: left;
            width: 50%;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        .text-right {
            text-align: right;
        }

        .signature-section {
            margin-top: 10px;
        }

        .right-align {
            float: right;
            text-align: right;
        }

        .content-section p {
            margin: 2px 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/bdbd.png') }}" alt="Bangladesh Logo" class="logo">
        <h2>Government of the People's Republic of Bangladesh</h2>
        <h3>National Board of Revenue</h3>
        <strong>Tax Invoice</strong>
        <p>[See clauses (GA) and (CHA) of Sub-Rule (1) of Rule 40]</p>
        <div class="invoice-type">
            <p style="font-size:8px; margin: 0;">Mushak 6.3</p>
        </div>
    </div>

    <div class="content-section clearfix">
        <div class="column">
            <p><strong>Name of Registered Person:</strong> {{ $sales->company->name}}</p>
            <p><strong>BIN of Registered Person:</strong> {{ $sales->company->company_bin}}</p>
            <p><strong>Address:</strong> {{ $sales->company->contact_address}}</p>
            <p><strong>Challan Issuing Address:</strong> {{ $sales->branch->address}}</p>
        </div>
        <div class="column">
            {{-- <img src="{{ public_path('images/qr.png') }}" alt="QR Code" style="float: right; width: 60px; height: 60px;"> --}}

        </div>
    </div>

    <div class="content-section clearfix">
        <div class="column">
            <p><strong>Name of Purchaser:</strong> {{$sales->customer_name}}</p>
            <p><strong>BIN of Purchaser (Where applicable):</strong> {{$sales->customer->bin}}</p>
            <p><strong>Address of Purchaser:</strong> {{$sales->customer_address}}</p>
            <p><strong>Destination of Supply:</strong> {{$sales->shipping_address}}</p>
            <p><strong>Vehicle Type and Number:</strong> {{$sales->vehicle_no}}</p>
        </div>
        <div class="column right-align">
            <p><strong>Challan No:</strong> {{$sales->sales_no}}</p>
            <p><strong>Reference No:</strong> {{$sales->reference_no}}</p>
            <p><strong>Date of Issue:</strong> {{date('d M Y', strtotime($sales->created_at))}}</p>
            <p><strong>Time of Issue:</strong> {{ date('h:i A', strtotime($sales->created_at)) }}</p>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>S/L NO</th>
                <th>Good/Service Description</th>
                <th>Unit of Supply</th>
                <th>Qty</th>
                <th>Unit Value (TAKA)</th>
                <th>Total Value (TAKA)</th>
                <th>SD Rate</th>
                <th>SD Amount</th>
                <th>VAT Rate</th>
                <th>VAT Amount (TAKA)</th>
                <th>Value Inc. Duty & Tax (TAKA)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>1</th>
                <th>2</th>
                <th>3</th>
                <th>4</th>
                <th>5</th>
                <th>6</th>
                <th>7</th>
                <th>8</th>
                <th>9</th>
                <th>10</th>
                <th>11</th>
            </tr>
                <?php 
            $totalPrice = 0;
            $totalQuantity = 0 ; 
            $totalVatAmount = 0;
            $totalWithVat = 0;
            ?>
                @foreach($sales->salesItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->itemInfo->title }}</td>
                    <td>{{ $item->itemInfo->unit_type }}</td>
                    <td>
                        <?php 
                    $totalQuantity += $item->qty
                    ?>
                        {{ $item->qty }}
                    </td>
                    <td class="text-right">{{ $item->price }}</td>
                    <td class="text-right">
                        <?php $totalPrice += $item->price * $item->qty; ?>
                        {{ number_format($item->price * $item->qty, 2) }}
                    </td>
                    <td></td>
                    <td></td>
                    <td class="text-right">{{ $item->vat_rate }}</td>
                    <td class="text-right">
                        <?php $totalVatAmount += $item->vat_amount; ?>
                        {{ number_format($item->vat_amount, 2) }}
                    </td>
                    <td class="text-right">
                        <?php 
                    $withVat = (($item->price * $item->qty) + $item->vat_amount);
                    $totalWithVat += $withVat;
                    ?>
                        {{ number_format($withVat, 2) }}
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="5" class="text-right"><strong>Total</strong></td>
                    <td class="text-right"><strong>{{ number_format(ceil($totalPrice), 2) }}</strong></td>

                    {{-- <td></td>
                    <td></td>
                    <td></td> --}}
                    <td colspan="3"></td>
                    <td class="text-right"><strong> {{ number_format(ceil($totalVatAmount), 2) }}</strong></td>
                    <td class="text-right"><strong> {{ number_format(ceil($totalWithVat), 2) }}</strong></td>

                </tr>
        </tbody>
    </table>

    <div class="content-section">
        @php
        use NumberToWords\NumberToWords;

        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        $totalWithVatInWords = ucfirst($numberTransformer->toWords($totalWithVat)) . ' Taka Only';
        $totalQcy = ucfirst($numberTransformer->toWords($totalQuantity)) . ' Piece Only';
        @endphp
        <p><strong>Quantity in Words:</strong> {{$totalQcy}}</p>
        <p><strong>Amount in Words:</strong> {{ $totalWithVatInWords }}</p>
    </div>

    <div class="content-section">
        <p><strong>Name of Authorized Person:</strong> </p>
        <p><strong>Designation:</strong> </p><br>
        <p> <strong>Signature:</strong></p>
        <p><strong>Seal:</strong> </P>
    </div>

    <p><strong>Note:</strong> Value excluding all types of Taxes</p>
</body>

</html>