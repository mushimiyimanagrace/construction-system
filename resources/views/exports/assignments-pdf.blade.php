<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Assignments Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin-bottom: 4px; color: #111827; }
        .subtitle { color: #6b7280; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f3f4f6; text-align: left; padding: 8px 10px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; border-bottom: 2px solid #e5e7eb; }
        td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
        .status { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; }
        .status.active { background: #dbeafe; color: #1d4ed8; }
        .status.completed { background: #d1fae5; color: #065f46; }
        .status.cancelled { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #9ca3af; }
    </style>
</head>
<body>
    <h1>Assignments Report</h1>
    <p class="subtitle">Generated on {{ now()->format('F d, Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Worker</th>
                <th>Project</th>
                <th>Role</th>
                <th>Status</th>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $assignment)
            <tr>
                <td><strong>{{ $assignment->worker->first_name }} {{ $assignment->worker->last_name }}</strong></td>
                <td>{{ $assignment->project->name }}</td>
                <td>{{ $assignment->role }}</td>
                <td><span class="status {{ $assignment->status }}">{{ ucwords($assignment->status) }}</span></td>
                <td>{{ $assignment->start_date->format('M d, Y') }}</td>
                <td>{{ $assignment->end_date?->format('M d, Y') ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($assignments->isEmpty())
        <p style="text-align:center;color:#9ca3af;margin-top:40px;">No assignments found.</p>
    @endif
    <div class="footer">ConstructPro Management System</div>
</body>
</html>
