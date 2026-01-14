<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .container {
            padding: 30px;
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .header-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }
        .header-right {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            text-align: right;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1a56db;
            margin-bottom: 5px;
        }
        .company-info {
            color: #666;
            font-size: 11px;
        }
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #1a56db;
            margin-bottom: 10px;
        }
        .invoice-info {
            font-size: 11px;
            color: #666;
        }
        .invoice-info strong {
            color: #333;
        }
        .divider {
            border-top: 2px solid #1a56db;
            margin: 20px 0;
        }
        .billing-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .billing-to {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .payment-info {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            text-align: right;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #1a56db;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .customer-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .customer-details {
            color: #666;
            font-size: 11px;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.items th {
            background-color: #1a56db;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
        }
        table.items th:last-child,
        table.items td:last-child {
            text-align: right;
        }
        table.items th:nth-child(3),
        table.items td:nth-child(3),
        table.items th:nth-child(4),
        table.items td:nth-child(4) {
            text-align: center;
        }
        table.items td {
            padding: 10px 8px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 11px;
        }
        table.items tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .totals {
            width: 300px;
            margin-left: auto;
            margin-bottom: 30px;
        }
        .totals-row {
            display: table;
            width: 100%;
            padding: 8px 0;
            border-bottom: 1px solid #e5e5e5;
        }
        .totals-label {
            display: table-cell;
            width: 50%;
            color: #666;
        }
        .totals-value {
            display: table-cell;
            width: 50%;
            text-align: right;
            font-weight: bold;
        }
        .totals-row.total {
            border-top: 2px solid #1a56db;
            border-bottom: none;
            margin-top: 10px;
            padding-top: 12px;
        }
        .totals-row.total .totals-label,
        .totals-row.total .totals-value {
            font-size: 16px;
            color: #1a56db;
        }
        .notes-section {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .notes-title {
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        .notes-content {
            color: #666;
            font-size: 11px;
        }
        .payment-instructions {
            background-color: #eff6ff;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #1a56db;
        }
        .payment-instructions-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: #1a56db;
        }
        .bank-info {
            font-size: 11px;
        }
        .bank-info p {
            margin-bottom: 3px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #e5e5e5;
            padding-top: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-draft { background-color: #e5e7eb; color: #374151; }
        .status-sent { background-color: #dbeafe; color: #1d4ed8; }
        .status-paid { background-color: #d1fae5; color: #047857; }
        .status-overdue { background-color: #fee2e2; color: #dc2626; }
        .status-cancelled { background-color: #fef3c7; color: #d97706; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                @if($company)
                    <div class="company-name">{{ $company->name }}</div>
                    <div class="company-info">
                        @if($company->address){{ $company->address }}<br>@endif
                        @if($company->city || $company->province){{ $company->city }}{{ $company->city && $company->province ? ', ' : '' }}{{ $company->province }} {{ $company->postal_code }}<br>@endif
                        @if($company->phone)Telp: {{ $company->phone }}<br>@endif
                        @if($company->email)Email: {{ $company->email }}<br>@endif
                        @if($company->npwp)NPWP: {{ $company->npwp }}@endif
                    </div>
                @else
                    <div class="company-name">Nama Perusahaan</div>
                    <div class="company-info">Silakan atur data perusahaan di pengaturan</div>
                @endif
            </div>
            <div class="header-right">
                <div class="invoice-title">INVOICE</div>
                <div class="invoice-info">
                    <strong>No. Invoice:</strong> {{ $invoice->invoice_number }}<br>
                    <strong>Tanggal:</strong> {{ $invoice->invoice_date->format('d F Y') }}<br>
                    <strong>Jatuh Tempo:</strong> {{ $invoice->due_date->format('d F Y') }}<br>
                    <span class="status-badge status-{{ $invoice->status }}">
                        @switch($invoice->status)
                            @case('draft') Draft @break
                            @case('sent') Terkirim @break
                            @case('paid') Lunas @break
                            @case('overdue') Jatuh Tempo @break
                            @case('cancelled') Dibatalkan @break
                        @endswitch
                    </span>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        <div class="billing-section">
            <div class="billing-to">
                <div class="section-title">Tagihan Kepada</div>
                <div class="customer-name">{{ $invoice->customer->name }}</div>
                <div class="customer-details">
                    @if($invoice->customer->address){{ $invoice->customer->address }}<br>@endif
                    @if($invoice->customer->city || $invoice->customer->province){{ $invoice->customer->city }}{{ $invoice->customer->city && $invoice->customer->province ? ', ' : '' }}{{ $invoice->customer->province }} {{ $invoice->customer->postal_code }}<br>@endif
                    @if($invoice->customer->phone)Telp: {{ $invoice->customer->phone }}<br>@endif
                    @if($invoice->customer->email)Email: {{ $invoice->customer->email }}<br>@endif
                    @if($invoice->customer->npwp)NPWP: {{ $invoice->customer->npwp }}@endif
                </div>
            </div>
            <div class="payment-info">
                @if($invoice->paymentMethod)
                    <div class="section-title">Metode Pembayaran</div>
                    <div style="font-size: 11px; color: #666;">
                        {{ $invoice->paymentMethod->name }}<br>
                        @if($invoice->paymentMethod->bank_name){{ $invoice->paymentMethod->bank_name }}<br>@endif
                        @if($invoice->paymentMethod->account_number){{ $invoice->paymentMethod->account_number }}<br>@endif
                        @if($invoice->paymentMethod->account_name)a.n. {{ $invoice->paymentMethod->account_name }}@endif
                    </div>
                @endif
            </div>
        </div>

        <table class="items">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 40%;">Deskripsi</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 10%;">Satuan</th>
                    <th style="width: 17%;">Harga Satuan</th>
                    <th style="width: 18%;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ number_format($item->quantity, 0, ',', '.') }}</td>
                        <td>{{ $item->unit }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="totals-row">
                <div class="totals-label">Subtotal</div>
                <div class="totals-value">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</div>
            </div>
            @if($invoice->tax_rate > 0)
                <div class="totals-row">
                    <div class="totals-label">PPN ({{ number_format($invoice->tax_rate, 0) }}%)</div>
                    <div class="totals-value">Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</div>
                </div>
            @endif
            @if($invoice->discount_amount > 0)
                <div class="totals-row">
                    <div class="totals-label">Diskon</div>
                    <div class="totals-value">- Rp {{ number_format($invoice->discount_amount, 0, ',', '.') }}</div>
                </div>
            @endif
            <div class="totals-row total">
                <div class="totals-label">TOTAL</div>
                <div class="totals-value">Rp {{ number_format($invoice->total, 0, ',', '.') }}</div>
            </div>
        </div>

        @if($invoice->notes)
            <div class="notes-section">
                <div class="notes-title">Catatan</div>
                <div class="notes-content">{{ $invoice->notes }}</div>
            </div>
        @endif

        @if($invoice->paymentMethod && $invoice->paymentMethod->instructions)
            <div class="payment-instructions">
                <div class="payment-instructions-title">Instruksi Pembayaran</div>
                <div class="bank-info">
                    {!! nl2br(e($invoice->paymentMethod->instructions)) !!}
                </div>
            </div>
        @endif

        <div class="footer">
            @if($company && $company->invoice_footer)
                {{ $company->invoice_footer }}
            @else
                Terima kasih atas kepercayaan Anda.
            @endif
        </div>
    </div>
</body>
</html>
