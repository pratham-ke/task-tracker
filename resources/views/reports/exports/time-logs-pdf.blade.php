<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Time Logs Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #3B82F6;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-item .number {
            font-size: 18px;
            font-weight: bold;
            color: #3B82F6;
        }
        .summary-item .label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        .duration {
            font-weight: bold;
            color: #3B82F6;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .user-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .user-header {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Time Logs Report</h1>
        <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="number">{{ $timeLogs->count() }}</div>
                <div class="label">Total Entries</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ floor($timeLogs->sum('duration') / 60) }}h {{ $timeLogs->sum('duration') % 60 }}m</div>
                <div class="label">Total Time</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $timeLogs->groupBy('user_id')->count() }}</div>
                <div class="label">Team Members</div>
            </div>
        </div>
    </div>

    @php
        $groupedLogs = $timeLogs->groupBy('user.name');
    @endphp

    @foreach($groupedLogs as $userName => $userLogs)
        <div class="user-section">
            <div class="user-header">
                {{ $userName }} - {{ floor($userLogs->sum('duration') / 60) }}h {{ $userLogs->sum('duration') % 60 }}m total
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Start Time</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($userLogs->sortByDesc('start_time') as $log)
                        <tr>
                            <td>{{ $log->start_time->format('M j, Y') }}</td>
                            <td>
                                <strong>{{ $log->task->title }}</strong>
                                @if($log->task->description)
                                    <br><small style="color: #666;">{{ Str::limit($log->task->description, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $log->task->project->name }}</td>
                            <td>{{ $log->start_time->format('g:i A') }}</td>
                            <td class="duration">
                                {{ floor($log->duration / 60) }}h {{ $log->duration % 60 }}m
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <div class="footer">
        <p>This report contains {{ $timeLogs->count() }} time log entries from WorkSphere Task Tracker</p>
    </div>
</body>
</html>