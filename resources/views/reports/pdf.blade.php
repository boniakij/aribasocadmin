<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.5; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #555; padding-bottom: 15px; }
        .logo { font-size: 24px; font-weight: bold; color: #4F46E5; }
        .dates { color: #666; font-size: 11px; margin-top: 5px; }
        
        .section-title { font-size: 16px; font-weight: bold; background: #eee; padding: 5px 10px; margin: 20px 0 10px; border-left: 4px solid #4F46E5; }
        
        /* Stats Grid */
        .stats-grid { width: 100%; margin-bottom: 20px; }
        .stats-card { background: #f8fafc; border: 1px solid #ddd; padding: 10px; text-align: center; width: 32%; float: left; margin-right: 1%; box-sizing: border-box; }
        .stats-card h3 { margin: 0; font-size: 11px; text-transform: uppercase; color: #666; }
        .stats-card .value { font-size: 24px; font-weight: bold; color: #333; margin-top: 5px; }
        .clearfix { clear: both; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; font-size: 11px; text-transform: uppercase; }
        .badge { padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: bold; color: #fff; }
        .bg-critical { background-color: #DC2626; }
        .bg-high { background-color: #EA580C; }
        .bg-medium { background-color: #D97706; }
        .bg-low { background-color: #2563EB; }

        /* Bar Chart */
        .bar-container { width: 100%; background: #eee; height: 8px; border-radius: 4px; overflow: hidden; margin-top: 4px; }
        .bar { height: 100%; background: #4F46E5; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">AribaSentry SOC</div>
        <div class="dates">{{ $title }} | {{ $startDate->format('Y-m-d') }} to {{ $endDate->format('Y-m-d') }}</div>
    </div>

    <!-- Executive Summary -->
    <div class="stats-grid">
        <div class="stats-card">
            <h3>Total Incidents</h3>
            <div class="value">{{ $stats['total_tickets'] }}</div>
        </div>
        <div class="stats-card">
            <h3>MTTR (Avg Hours)</h3>
            <div class="value">{{ $stats['mttr_hours'] }}h</div>
        </div>
        <div class="stats-card" style="margin-right: 0;">
            <h3>SLA Breaches</h3>
            <div class="value" style="color: {{ $stats['sla_breaches'] > 0 ? '#DC2626' : '#16A34A' }}">{{ $stats['sla_breaches'] }}</div>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="stats-grid">
        <div class="stats-card">
            <h3>Critical Alerts</h3>
            <div class="value">{{ $stats['critical_alerts'] }}</div>
        </div>
        <div class="stats-card">
            <h3>Open Tickets</h3>
            <div class="value">{{ $stats['open_tickets'] }}</div>
        </div>
        <div class="stats-card" style="margin-right: 0;">
            <h3>Resolved</h3>
            <div class="value">{{ $stats['resolved'] }}</div>
        </div>
    </div>
    <div class="clearfix"></div>

    <!-- Top Threats -->
    <div class="section-title">Top Threat Vectors</div>
    <table>
        <thead>
            <tr>
                <th width="70%">Rule Description</th>
                <th width="30%">Frequency</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topRules as $rule)
                @php $pct = ($stats['critical_alerts'] > 0) ? ($rule['count'] / $stats['critical_alerts']) * 100 : 0; @endphp
                <tr>
                    <td>
                        {{ $rule['description'] }}
                        <div class="bar-container">
                            <div class="bar" style="width: {{ $pct }}%"></div>
                        </div>
                    </td>
                    <td style="font-weight: bold;">{{ $rule['count'] }} ({{ round($pct) }}%)</td>
                </tr>
            @endforeach
            @if(count($topRules) == 0)
                <tr><td colspan="2" style="text-align: center; color: #777;">No threats detected in this period.</td></tr>
            @endif
        </tbody>
    </table>

    <!-- Recent Incidents -->
    <div class="section-title">Critical Incidents</div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Severity</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets->where('severity', 'critical')->take(10) as $ticket)
                <tr>
                    <td>#{{ $ticket->id }}</td>
                    <td>{{ Str::limit($ticket->title, 50) }}</td>
                    <td><span class="badge bg-critical">{{ strtoupper($ticket->severity) }}</span></td>
                    <td>{{ ucfirst($ticket->status) }}</td>
                    <td>{{ $ticket->created_at->format('M d H:i') }}</td>
                </tr>
            @endforeach
             @if($tickets->where('severity', 'critical')->count() == 0)
                <tr><td colspan="5" style="text-align: center; color: #777;">No critical incidents found.</td></tr>
            @endif
        </tbody>
    </table>

    <!-- Shift Activity -->
    <div class="section-title">SOC Shift Activity</div>
    <table>
        <thead>
            <tr>
                <th>Officer</th>
                <th>Shift Started</th>
                <th>Shift Ened</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shifts as $shift)
                <tr>
                    <td>{{ $shift->user->name ?? 'Unknown' }}</td>
                    <td>{{ $shift->shift_start->format('M d H:i') }}</td>
                    <td>{{ $shift->shift_end ? $shift->shift_end->format('M d H:i') : 'Active' }}</td>
                    <td>
                        @if(!$shift->shift_end) <span class="badge bg-high">ACTIVE</span> 
                        @else <span class="badge bg-low">COMPLETED</span> @endif
                    </td>
                </tr>
            @endforeach
            @if($shifts->count() == 0)
                <tr><td colspan="4" style="text-align: center; color: #777;">No shift activity recorded.</td></tr>
            @endif
        </tbody>
    </table>

    <div style="font-size: 10px; color: #999; text-align: center; margin-top: 50px; border-top: 1px solid #eee; padding-top: 10px;">
        Generated by AribaSentry on {{ now()->toDateTimeString() }} | Confidential
    </div>
</body>
</html>