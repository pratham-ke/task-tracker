<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Projects Report</title>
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
        .project {
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
            padding: 15px;
            page-break-inside: avoid;
        }
        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .project-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .project-status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-active { background-color: #d1fae5; color: #065f46; }
        .status-completed { background-color: #dbeafe; color: #1e40af; }
        .status-on_hold { background-color: #fef3c7; color: #92400e; }
        .status-cancelled { background-color: #fecaca; color: #991b1b; }
        .project-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 15px;
        }
        .meta-item {
            font-size: 11px;
        }
        .meta-label {
            font-weight: bold;
            color: #666;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 5px;
        }
        .progress-fill {
            height: 100%;
            background-color: #3B82F6;
            transition: width 0.3s ease;
        }
        .team-members {
            margin-top: 10px;
        }
        .team-member {
            display: inline-block;
            margin-right: 10px;
            font-size: 10px;
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 3px;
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
        <h1>Projects Report</h1>
        <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="number">{{ $projects->count() }}</div>
                <div class="label">Total Projects</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $projects->where('status', 'active')->count() }}</div>
                <div class="label">Active</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ $projects->where('status', 'completed')->count() }}</div>
                <div class="label">Completed</div>
            </div>
            <div class="summary-item">
                <div class="number">{{ round($projects->avg('completion_percentage'), 1) }}%</div>
                <div class="label">Avg Completion</div>
            </div>
        </div>
    </div>

    @foreach($projects as $project)
        <div class="project">
            <div class="project-header">
                <div class="project-title">{{ $project->name }}</div>
                <span class="project-status status-{{ $project->status }}">
                    {{ ucfirst($project->status) }}
                </span>
            </div>

            @if($project->description)
                <p style="margin: 10px 0; color: #666; font-size: 11px;">{{ $project->description }}</p>
            @endif

            <div class="project-meta">
                <div class="meta-item">
                    <div class="meta-label">Start Date:</div>
                    <div>{{ $project->start_date->format('M j, Y') }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">End Date:</div>
                    <div>{{ $project->end_date ? $project->end_date->format('M j, Y') : 'Not set' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Total Tasks:</div>
                    <div>{{ $project->tasks->count() }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Completed Tasks:</div>
                    <div>{{ $project->tasks->where('status', 'done')->count() }}</div>
                </div>
            </div>

            <div style="margin-bottom: 10px;">
                <div class="meta-label">Progress: {{ $project->completion_percentage }}%</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $project->completion_percentage }}%"></div>
                </div>
            </div>

            @if($project->users->count() > 0)
                <div class="team-members">
                    <div class="meta-label">Team Members:</div>
                    @foreach($project->users as $user)
                        <span class="team-member">{{ $user->name }}</span>
                    @endforeach
                </div>
            @endif

            <div style="margin-top: 10px; font-size: 10px; color: #666;">
                Created by {{ $project->creator->name }} on {{ $project->created_at->format('M j, Y') }}
            </div>
        </div>
    @endforeach

    <div class="footer">
        <p>This report contains {{ $projects->count() }} projects from WorkSphere Task Tracker</p>
    </div>
</body>
</html>