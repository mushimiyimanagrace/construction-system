<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Workers Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin-bottom: 4px; color: #111827; }
        .subtitle { color: #6b7280; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f3f4f6; text-align: left; padding: 8px 10px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; border-bottom: 2px solid #e5e7eb; }
        td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
        .status { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; }
        .status.active { background: #d1fae5; color: #065f46; }
        .status.inactive { background: #fef3c7; color: #92400e; }
        .status.terminated { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #9ca3af; }
    </style>
</head>
<body>
    <h1>Workers Report</h1>
    <p class="subtitle">Generated on {{ now()->format('F d, Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Salary</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workers as $worker)
            <tr>
                <td><strong>{{ $worker->first_name }} {{ $worker->last_name }}</strong></td>
                <td>{{ $worker->email }}</td>
                <td>{{ $worker->phone ?? '—' }}</td>
                <td>{{ $worker->role }}</td>
                <td><span class="status {{ $worker->status }}">{{ ucwords($worker->status) }}</span></td>
                <td>{{ $worker->salary ? '$' . number_format($worker->salary, 2) : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($workers->isEmpty())
        <p style="text-align:center;color:#9ca3af;margin-top:40px;">No workers found.</p>
    @endif
    <div class="footer">ConstructPro Management System</div>
</body>
</html>
