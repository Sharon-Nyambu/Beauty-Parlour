<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 40px;
        }
        header {
            border-bottom: 3px solid #4f46e5;
            margin-bottom: 40px;
            padding-bottom: 20px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 10px;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .invoice-details {
            display: table;
            width: 100%;
            margin-bottom: 40px;
        }
        .detail-row {
            display: table-row;
        }
        .detail-label {
            display: table-cell;
            width: 150px;
            font-weight: bold;
            padding: 8px 0;
            color: #666;
        }
        .detail-value {
            display: table-cell;
            padding: 8px 0;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            background-color: #f3f4f6;
            padding: 10px;
            margin-top: 30px;
            margin-bottom: 15px;
            border-left: 4px solid #4f46e5;
        }
        .customer-info, .service-info {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            width: 150px;
            font-weight: bold;
            padding: 8px 0;
            color: #666;
        }
        .info-value {
            display: table-cell;
            padding: 8px 0;
        }
        .amount-section {
            text-align: right;
            margin-top: 40px;
            border-top: 2px solid #e5e7eb;
            padding-top: 20px;
        }
        .total-amount {
            font-size: 32px;
            font-weight: bold;
            color: #16a34a;
            margin-bottom: 10px;
        }
        .status {
            font-size: 16px;
            font-weight: bold;
            padding: 10px 15px;
            display: inline-block;
            border-radius: 4px;
            margin-top: 10px;
        }
        .status.paid {
            background-color: #dcfce7;
            color: #166534;
        }
        .status.pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .receipt-section {
            background-color: #dcfce7;
            border: 2px solid #16a34a;
            padding: 20px;
            margin-top: 30px;
            border-radius: 4px;
            text-align: center;
        }
        .receipt-section p {
            margin-bottom: 5px;
        }
        .receipt-title {
            font-weight: bold;
            font-size: 16px;
            color: #166534;
            margin-bottom: 10px;
        }
        .receipt-number {
            font-size: 18px;
            font-weight: bold;
            color: #166534;
        }
        footer {
            border-top: 2px solid #e5e7eb;
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f3f4f6;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #d1d5db;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div class="logo">Beauty Parlour System</div>
            <div class="invoice-title">INVOICE #{{ $invoice->id }}</div>
            <div class="invoice-details">
                <div class="detail-row">
                    <div class="detail-label">Date Issued:</div>
                    <div class="detail-value">{{ $invoice->created_at->format('d M Y') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Invoice Date:</div>
                    <div class="detail-value">{{ $invoice->created_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </header>

        <!-- Customer Information -->
        <div class="section-title">Customer Information</div>
        <div class="customer-info">
            <div class="info-row">
                <div class="info-label">Name:</div>
                <div class="info-value">{{ $invoice->appointment->customer->user->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $invoice->appointment->customer->user->email }}</div>
            </div>
            @if($invoice->appointment->customer->phone)
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div class="info-value">{{ $invoice->appointment->customer->phone }}</div>
            </div>
            @endif
        </div>

        <!-- Service Information -->
        <div class="section-title">Service Details</div>
        <div class="service-info">
            <div class="info-row">
                <div class="info-label">Service:</div>
                <div class="info-value">{{ $invoice->appointment->service->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Category:</div>
                <div class="info-value">{{ $invoice->appointment->service->category->name ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Staff Member:</div>
                <div class="info-value">{{ $invoice->appointment->staff->user->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Appointment Date:</div>
                <div class="info-value">{{ $invoice->appointment->appointment_date ? \Carbon\Carbon::parse($invoice->appointment->appointment_date)->format('d M Y') : 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Time:</div>
                <div class="info-value">{{ $invoice->appointment->start_time ? \Carbon\Carbon::parse($invoice->appointment->start_time)->format('g:i A') : 'N/A' }}</div>
            </div>
        </div>

        <!-- Amount Section -->
        <div class="amount-section">
            <div class="total-amount">KSh{{ number_format($invoice->total_amount) }}</div>
            <div class="status {{ $invoice->status }}">
                {{ ucfirst($invoice->status) }}
            </div>
        </div>

        <!-- Payment Receipt (if paid) -->
        @if($invoice->status == 'paid' && $invoice->mpesa_receipt)
        <div class="receipt-section">
            <div class="receipt-title">Payment Confirmed</div>
            <p>M-Pesa Receipt Number:</p>
            <div class="receipt-number">{{ $invoice->mpesa_receipt }}</div>
        </div>
        @endif

        <!-- Footer -->
        <footer>
            <p>This is an automatically generated invoice. Thank you for your business!</p>
            <p>Generated on {{ now()->format('d M Y H:i:s') }}</p>
        </footer>
    </div>
</body>
</html>
