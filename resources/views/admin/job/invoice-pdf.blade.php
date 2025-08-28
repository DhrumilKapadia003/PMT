<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .invoice-box {
            width: 100%;
            padding: 20px;
        }

        h1 {
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            margin-top: 20px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        .info-table,
        .pricing-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .info-table td,
        .pricing-table td,
        .pricing-table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .info-table td {
            width: 50%;
        }

        .pricing-table th {
            background-color: #f0f0f0;
        }

        .right-align {
            text-align: right;
        }

        .total {
            font-weight: bold;
            margin-top: 10px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <h1>Invoice #{{ $invoice->invoice_number }}</h1>

        <div class="section-title">Job Details</div>
        <table class="info-table">
            <tr>
                <td><strong>Date:</strong> {{ $job->created_at->format('Y-m-d') }}</td>
                <td><strong>Provider:</strong> {{ $invoice->provider->name ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Job Number:</strong> {{ $job->id }}</td>
                <td><strong>Vendor:</strong> {{ $invoice->vendor->name ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Job Date:</strong> {{ $job->job_date }}</td>
                <td><strong>Customer:</strong> {{ $invoice->job->customer->first_name ?? '-' }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>Service:</strong> {{ $job->service->service_name ?? '-' }}</td>
            </tr>
        </table>

        <div class="section-title">Billing Details</div>
        <table class="pricing-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="right-align">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Service Charge ({{ $job->service->service_name ?? '-' }})</td>
                    <td class="right-align">${{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="section-title">Pricing Details</div>
        <table class="pricing-table">

            {{-- @if ()

            @else

            @endif --}}

            @if ($invoice->base_price !== null)
            <tr>
                <td>Base Price</td>
                <td class="right-align">${{ number_format($invoice->base_price, 2) }}</td>
            </tr>
            <tr>
                <td>Visit Price</td>
                <td class="right-align">${{ number_format($invoice->visit_price, 2) }}</td>
            </tr>
            <tr>
                <td>Price Per Mile</td>
                <td class="right-align">${{ number_format($invoice->price_per_mile, 2) }}</td>
            </tr>
            @elseif ($invoice->price_type === 'Range Wise')

             <tr>
                <td>Miles From</td>
                <td class="right-align">${{ number_format($invoice->from) }}</td>
            </tr>
            <tr>
                <td>Miles To</td>
                <td class="right-align">${{ number_format($invoice->to) }}</td>
            </tr>
            <tr>
                <td>Price</td>
                <td class="right-align">${{ number_format($invoice->price) }}</td>
            </tr>

            @else
             <tr>
                <td>Fixed Price</td>
                <td class="right-align">${{ number_format($invoice->fixed_price) }}</td>
            </tr>

            @endif

        </table>

        <p class="total">Total Amount: ${{ number_format($invoice->total_amount, 2) }}</p>
    </div>
</body>

</html>
