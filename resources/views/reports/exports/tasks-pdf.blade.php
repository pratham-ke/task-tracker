<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tasks Report</title>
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
            grid-template-columns: repeat(4, 1fr);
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
        .priority-low { background-color: #d1fae5; color: #065f46; }
        .priority-medium { background-color: #fef3c7; color: #92400e; }
        .priority-major { background-color: #fed7aa; color: #9a3412; }
        .priority-critical { background-color: #fecaca; color: #991b1b; }
        .status-backlog { background-color: #f3f4f6; color: #374151; }
        .status-in_progress { background-color: #dbeafe; color: #1e40af; }
        .status-review { background-color: #e9d5ff; color: #7c2d12; }
        .status-done { background-color: #d1fae5; color: #065f46; }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Tasks Report</h1>
        <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="number">{{ $tasks->count() }}</div>
                <div class="label">Total Tasks</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $tasks->where('status', 'done')->count() }}</div>
                <div class="label">Completed</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $tasks->where('status', 'in_progress')->count() }}</div>
                <div class="label">In Progress</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $tasks->filter(function($task) { return $task->due_date && $task->due_date->isPast() && $task->status !== 'done'; })->count() }}</div>
                <div class="label">Overdue</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Task</th>
                <th>Project</th>
                <th>Assignee</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>
                        <strong>{{ $task->title }}</strong>
                        @if($task->description)
                            <br><small style="color: #666;">{{ Str::limit($task->description, 100) }}</small>
                        @endif
                    </td>
                    <td>{{ $task->project->name }}</td>
                    <td>{{ $task->assignee ? $task->assignee->name : 'Unassigned' }}</td>
                    <td>
                        <span class="badge priority-{{ $task->priority }}">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge status-{{ $task->status }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>
                    <td>
                        @if($task->due_date)
                            {{ $task->due_date->format('M j, Y') }}
                            @if($task->due_date->isPast() && $task->status !== 'done')
                                <br><small style="color: #dc2626;">(Overdue)</small>
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $task->created_at->format('M j, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This report contains {{ $tasks->count() }} tasks from WorkSphere Task Tracker</p>
    </div>
</body>
</html>