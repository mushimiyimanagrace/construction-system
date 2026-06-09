<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Materials Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin-bottom: 4px; color: #111827; }
        .subtitle { color: #6b7280; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f3f4f6; text-align: left; padding: 8px 10px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; border-bottom: 2px solid #e5e7eb; }
        td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #9ca3af; }
    </style>
</head>
<body>
    <h1>Materials Report</h1>
    <p class="subtitle">Generated on {{ now()->format('F d, Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Project</th>
                <th>Supplier</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total Cost</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materials as $material)
            <tr>
                <td><strong>{{ $material->name }}</strong></td>
                <td>{{ $material->project->name }}</td>
                <td>{{ $material->supplier ?? '—' }}</td>
                <td>{{ number_format($material->quantity, 2) }} {{ $material->unit }}</td>
                <td>${{ number_format($material->unit_price, 2) }}</td>
                <td><strong>${{ number_format($material->quantity * $material->unit_price, 2) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($materials->isEmpty())
        <p style="text-align:center;color:#9ca3af;margin-top:40px;">No materials found.</p>
    @endif
    <div class="footer">ConstructPro Management System</div>
</body>
</html>
