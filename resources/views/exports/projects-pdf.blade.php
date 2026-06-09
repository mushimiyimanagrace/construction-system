<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Projects Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin-bottom: 4px; color: #111827; }
        .subtitle { color: #6b7280; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f3f4f6; text-align: left; padding: 8px 10px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; border-bottom: 2px solid #e5e7eb; }
        td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
        .status { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; background: #dbeafe; color: #1d4ed8; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #9ca3af; }
    </style>
</head>
<body>
    <h1>Projects Report</h1>
    <p class="subtitle">Generated on {{ now()->format('F d, Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Location</th>
                <th>Status</th>
                <th>Budget</th>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td><strong>{{ $project->name }}</strong></td>
                <td>{{ $project->location ?? '—' }}</td>
                <td><span class="status">{{ str_replace('_', ' ', ucwords($project->status)) }}</span></td>
                <td>{{ $project->budget ? '$' . number_format($project->budget, 2) : '—' }}</td>
                <td>{{ $project->start_date->format('M d, Y') }}</td>
                <td>{{ $project->end_date?->format('M d, Y') ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($projects->isEmpty())
        <p style="text-align:center;color:#9ca3af;margin-top:40px;">No projects found.</p>
    @endif
    <div class="footer">ConstructPro Management System</div>
</body>
</html>
