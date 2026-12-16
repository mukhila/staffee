<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 28px 34px;
            background: #ffffff;
        }
        table { width: 100%; border-collapse: collapse; }
        .header-table { border-bottom: 2px solid #0f172a; padding-bottom: 14px; margin-bottom: 20px; }
        .company-name { font-size: 18px; font-weight: bold; color: #0f172a; }
        .company-meta { font-size: 10px; color: #475569; line-height: 1.5; margin-top: 4px; }
        .bill-label { font-size: 22px; font-weight: bold; color: #2563eb; text-align: right; letter-spacing: 0.04em; }
        .bill-num { font-size: 12px; font-weight: bold; color: #0f172a; text-align: right; margin-top: 4px; }
        .status-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            background: #e2e8f0;
            color: #1e293b;
            margin-top: 6px;
        }
        .status-paid { background: #dcfce7; color: #166534; }
        .status-sent { background: #dbeafe; color: #1e40af; }
        .status-overdue { background: #fee2e2; color: #991b1b; }

        .meta-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .meta-box td {
            padding: 12px 14px;
            vertical-align: top;
        }
        .section-kicker {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            margin-bottom: 5px;
        }
        .client-name { font-size: 13px; font-weight: bold; color: #0f172a; margin-bottom: 3px; }
        .muted { color: #475569; font-size: 10px; line-height: 1.5; }

        .items-table { margin-bottom: 20px; }
        .items-table th {
            background: #0f172a;
            color: #ffffff;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 8px 10px;
            text-align: left;
        }
        .items-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10.5px;
            vertical-align: top;
        }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }

        .totals-wrap td { vertical-align: top; }
        .totals-table td {
            padding: 6px 10px;
            font-size: 10.5px;
            border-bottom: 1px solid #f1f5f9;
        }
        .totals-grand td {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            background: #f1f5f9;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            padding: 9px 10px;
        }
        .balance-row td {
            font-size: 12px;
            font-weight: bold;
            color: #2563eb;
            background: #eff6ff;
            padding: 8px 10px;
        }
        .notes-box {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 10px 12px;
            border-radius: 5px;
            font-size: 10px;
            color: #475569;
            line-height: 1.5;
        }
        .footer {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="width: 58%; vertical-align: top; padding-bottom: 14px;">
                @if(!empty($company['logo']))
                <img src="{{ $company['logo'] }}" alt="{{ $company['name'] }}" style="max-height: 46px; max-width: 150px; margin-bottom: 8px;"><br>
                @endif
                <div class="company-name">{{ $company['name'] ?: 'Staffee' }}</div>
                <div class="company-meta">
                    @if(!empty($company['address'])){!! nl2br(e($company['address'])) !!}<br>@endif
                    @if(!empty($company['email'])){{ $company['email'] }}@endif
                    @if(!empty($company['email']) && !empty($company['phone'])) &middot; @endif
                    @if(!empty($company['phone'])){{ $company['phone'] }}@endif
                </div>
            </td>
            <td style="width: 42%; vertical-align: top; text-align: right; padding-bottom: 14px;">
                <div class="bill-label">INVOICE BILL</div>
                <div class="bill-num">#{{ $invoice->invoice_number }}</div>
                @php
                    $statusCls = match($invoice->status) {
                        'paid' => 'status-paid',
                        'sent', 'partial' => 'status-sent',
                        'overdue' => 'status-overdue',
                        default => '',
                    };
                @endphp
                <div><span class="status-pill {{ $statusCls }}">{{ strtoupper($invoice->status) }}</span></div>
            </td>
        </tr>
    </table>

    <table class="meta-box">
        <tr>
            <td style="width: 55%; border-right: 1px solid #e2e8f0;">
                <div class="section-kicker">Bill To</div>
                <div class="client-name">{{ $invoice->client?->name }}</div>
                <div class="muted">
                    @if($invoice->client?->contact_person)Attn: {{ $invoice->client->contact_person }}<br>@endif
                    @if($invoice->client?->address){!! nl2br(e($invoice->client->address)) !!}<br>@endif
                    @if($invoice->client?->country){{ $invoice->client->country }}<br>@endif
                    @if($invoice->client?->email){{ $invoice->client->email }}<br>@endif
                    @if($invoice->client?->phone){{ $invoice->client->phone }}<br>@endif
                    @if($invoice->client?->gst_number)<strong>GST / Tax ID:</strong> {{ $invoice->client->gst_number }}@endif
                </div>
            </td>
            <td style="width: 45%;">
                <div class="section-kicker">Invoice Details</div>
                <table>
                    <tr>
                        <td style="padding: 3px 0; font-size: 10px; color: #64748b;">Invoice Date:</td>
                        <td style="padding: 3px 0; font-size: 10px; font-weight: bold; text-align: right;">{{ $invoice->invoice_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 0; font-size: 10px; color: #64748b;">Due Date:</td>
                        <td style="padding: 3px 0; font-size: 10px; font-weight: bold; text-align: right;">{{ $invoice->due_date->format('d M Y') }}</td>
                    </tr>
                    @if($invoice->billing_month)
                    <tr>
                        <td style="padding: 3px 0; font-size: 10px; color: #64748b;">Billing Month:</td>
                        <td style="padding: 3px 0; font-size: 10px; font-weight: bold; text-align: right;">{{ \Carbon\Carbon::createFromFormat('Y-m', $invoice->billing_month)->format('F Y') }}</td>
                    </tr>
                    @endif
                    @if($invoice->project)
                    <tr>
                        <td style="padding: 3px 0; font-size: 10px; color: #64748b;">Project:</td>
                        <td style="padding: 3px 0; font-size: 10px; font-weight: bold; text-align: right;">{{ $invoice->project->name }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 3px 0; font-size: 10px; color: #64748b;">Currency:</td>
                        <td style="padding: 3px 0; font-size: 10px; font-weight: bold; text-align: right;">{{ $invoice->currency }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 6%;">#</th>
                <th style="width: 44%;">Service / Description</th>
                <th class="text-right" style="width: 10%;">Qty</th>
                <th class="text-right" style="width: 15%;">Unit Price</th>
                <th class="text-right" style="width: 10%;">Tax %</th>
                <th class="text-right" style="width: 15%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
            <tr>
                <td class="muted">{{ $idx + 1 }}</td>
                <td><strong>{{ $item->description }}</strong></td>
                <td class="text-right">{{ rtrim(rtrim((string) $item->quantity, '0'), '.') }}</td>
                <td class="text-right">{{ number_format((float) $item->unit_price, 2) }}</td>
                <td class="text-right">{{ rtrim(rtrim((string) $item->tax_rate, '0'), '.') }}%</td>
                <td class="text-right"><strong>{{ number_format((float) $item->line_total, 2) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-wrap">
        <tr>
            <td style="width: 54%; padding-right: 18px;">
                @if($invoice->notes)
                <div class="section-kicker">Notes &amp; Payment Terms</div>
                <div class="notes-box">{!! nl2br(e($invoice->notes)) !!}</div>
                @endif
            </td>
            <td style="width: 46%;">
                <table class="totals-table">
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-right">{{ $invoice->currency }} {{ number_format((float) $invoice->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Tax</td>
                        <td class="text-right">{{ $invoice->currency }} {{ number_format((float) $invoice->tax_amount, 2) }}</td>
                    </tr>
                    @if(bccomp((string) $invoice->discount_amount, '0', 6) > 0)
                    <tr>
                        <td>Discount</td>
                        <td class="text-right" style="color: #dc2626;">- {{ $invoice->currency }} {{ number_format((float) $invoice->discount_amount, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="totals-grand">
                        <td>Total</td>
                        <td class="text-right">{{ $invoice->currency }} {{ number_format((float) $invoice->total_amount, 2) }}</td>
                    </tr>
                    @if(bccomp((string) $invoice->amount_paid, '0', 6) > 0)
                    <tr>
                        <td>Amount Paid</td>
                        <td class="text-right" style="color: #16a34a;">{{ $invoice->currency }} {{ number_format((float) $invoice->amount_paid, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="balance-row">
                        <td>Balance Due</td>
                        <td class="text-right">{{ $invoice->currency }} {{ number_format((float) $invoice->balanceDue(), 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="footer">
        <tr>
            <td>Generated by {{ $company['name'] ?: 'Staffee' }} on {{ now()->format('d M Y, H:i') }}</td>
            <td class="text-right">Thank you for your business.</td>
        </tr>
    </table>
</body>
</html>
