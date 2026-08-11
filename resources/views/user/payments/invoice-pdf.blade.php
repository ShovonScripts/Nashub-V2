<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1a1a2e; line-height: 1.5; }
        .header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #f97316; }
        .company-name { font-size: 22px; font-weight: bold; color: #f97316; }
        .invoice-title { font-size: 28px; font-weight: bold; color: #1a1a2e; margin: 0; }
        .invoice-number { font-size: 14px; color: #666; margin-top: 4px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge-paid { background: #d1fae5; color: #059669; }
        .details { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .detail-card { width: 48%; }
        .detail-card h3 { font-size: 11px; text-transform: uppercase; color: #999; margin-bottom: 6px; }
        .detail-card p { margin: 2px 0; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f97316; color: white; text-align: left; padding: 10px 12px; font-size: 11px; text-transform: uppercase; }
        td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 12px; }
        .total-row td { font-weight: bold; border-top: 2px solid #1a1a2e; border-bottom: none; font-size: 14px; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e5e7eb; text-align: center; font-size: 10px; color: #999; }
        .footer-note { margin-top: 30px; padding: 15px; background: #f9fafb; border-radius: 8px; font-size: 11px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="company-name">{{ $settings['company_name'] ?? $settings['site_name'] ?? config('app.name') }}</div>
            @if(!empty($settings['address']))
            <p style="font-size:11px;color:#666;margin-top:4px;">{{ $settings['address'] }}</p>
            @endif
        </div>
        <div style="text-align:right;">
            <div class="invoice-title">INVOICE</div>
            <div class="invoice-number">{{ $payment->invoice_number ?? 'INV-' . str_pad((string) $payment->id, 4, '0', STR_PAD_LEFT) }}</div>
            <div style="margin-top:6px;"><span class="badge badge-paid">Paid</span></div>
        </div>
    </div>

    <div class="details">
        <div class="detail-card">
            <h3>Bill To</h3>
            <p><strong>{{ $user->name }}</strong></p>
            <p>{{ $user->email }}</p>
        </div>
        <div class="detail-card" style="text-align:right;">
            <h3>Invoice Details</h3>
            <p><strong>Date:</strong> {{ $payment->paid_at?->format('d M Y') ?? $payment->created_at->format('d M Y') }}</p>
            <p><strong>Payment:</strong> {{ ucfirst(str_replace('_', ' ', $payment->type)) }}</p>
            @if($payment->plan_type)
            <p><strong>Plan:</strong> {{ ucfirst(str_replace('_', ' ', $payment->plan_type)) }}</p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align:right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    {{ ucfirst(str_replace('_', ' ', $payment->type)) }}
                    @if($payment->plan_type)
                        — {{ ucfirst(str_replace('_', ' ', $payment->plan_type)) }}
                    @endif
                    @if($payment->type === 'setup_fee')
                        <br><small style="color:#666;">Includes 3 months free hosting</small>
                    @endif
                </td>
                <td style="text-align:right;">{{ $payment->getFormattedAmount() }}</td>
            </tr>
            <tr class="total-row">
                <td>Total</td>
                <td style="text-align:right;">{{ $payment->getFormattedAmount() }}</td>
            </tr>
        </tbody>
    </table>

    @if(!empty($settings['invoice_footer']))
    <div class="footer-note">{{ $settings['invoice_footer'] }}</div>
    @endif

    <div class="footer">
        <p>{{ $settings['company_legal'] ?? 'NasHub — Professional Portfolio Websites' }}</p>
        @if(!empty($settings['site_email']))<p>{{ $settings['site_email'] }}</p>@endif
    </div>
</body>
</html>
