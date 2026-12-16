<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #1e293b; background: #f8fafc; margin: 0; padding: 24px;">
    <div style="max-width: 620px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
        <div style="background: #0f172a; color: #ffffff; padding: 20px 24px;">
            <div style="font-size: 18px; font-weight: 700;">{{ $company['name'] ?: 'Staffee' }}</div>
            <div style="font-size: 13px; color: #cbd5e1; margin-top: 4px;">Invoice Bill #{{ $invoice->invoice_number }}</div>
        </div>

        <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
            <p style="margin: 0 0 12px;">Hello {{ $invoice->client?->contact_person ?: ($invoice->client?->name ?? 'Client') }},</p>

            @if($customMessage)
                <p style="margin: 0 0 16px; white-space: pre-line;">{{ $customMessage }}</p>
            @else
                <p style="margin: 0 0 16px;">
                    Please find attached your invoice bill <strong>{{ $invoice->invoice_number }}</strong>
                    @if($invoice->billing_month)
                        for <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $invoice->billing_month)->format('F Y') }}</strong>
                    @endif
                    @if($invoice->project)
                        ({{ $invoice->project->name }})
                    @endif.
                </p>
            @endif

            <table style="width: 100%; border-collapse: collapse; margin: 16px 0; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; color: #64748b;">Invoice Number</td>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: 700; text-align: right;">{{ $invoice->invoice_number }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;">Invoice Date</td>
                    <td style="padding: 10px 14px; font-size: 13px; text-align: right; border-top: 1px solid #e2e8f0;">{{ $invoice->invoice_date->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;">Due Date</td>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: 700; text-align: right; border-top: 1px solid #e2e8f0;">{{ $invoice->due_date->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;">Total Amount</td>
                    <td style="padding: 10px 14px; font-size: 14px; font-weight: 700; text-align: right; border-top: 1px solid #e2e8f0;">{{ $invoice->currency }} {{ number_format((float) $invoice->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;">Balance Due</td>
                    <td style="padding: 10px 14px; font-size: 15px; font-weight: 800; color: #2563eb; text-align: right; border-top: 1px solid #e2e8f0;">{{ $invoice->currency }} {{ number_format((float) $invoice->balanceDue(), 2) }}</td>
                </tr>
            </table>

            <p style="margin: 16px 0 0; font-size: 13px; color: #64748b;">
                The complete itemized PDF invoice bill is attached to this email.
            </p>
        </div>

        <div style="padding: 14px 24px; background: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b;">
            {{ $company['name'] ?: 'Staffee' }}
            @if(!empty($company['email'])) &middot; {{ $company['email'] }} @endif
            @if(!empty($company['phone'])) &middot; {{ $company['phone'] }} @endif
        </div>
    </div>
</body>
</html>
