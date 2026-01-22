<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Analytics Report - {{ $schoolYear }}-{{ $schoolYear + 1 }} Semester {{ $semester }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        h2 {
            color: #0066cc;
            border-bottom: 2px solid #0066cc;
            padding-bottom: 5px;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #0066cc;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: black;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .summary-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Organization Performance Analytics Report</h1>
    <div class="summary-box">
        <strong>Academic Year:</strong> {{ $schoolYear }}-{{ $schoolYear + 1 }}<br>
        <strong>Semester:</strong> {{ $semester == '1' ? '1st Semester (August - December)' : '2nd Semester (January - May)' }}<br>
        <strong>Generated:</strong> {{ date('F d, Y h:i A') }}
    </div>

    <h2>1. Event Performance Metrics</h2>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Organization</th>
                <th class="text-center">Total Events</th>
                <th class="text-center">Total Attendees</th>
                <th class="text-center">Avg Rating</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eventPerformance as $index => $perf)
            <tr>
                <td class="text-center">#{{ $index + 1 }}</td>
                <td>{{ $perf->orgs_name }}</td>
                <td class="text-center">{{ $perf->total_events }}</td>
                <td class="text-center">{{ number_format($perf->total_attendees) }}</td>
                <td class="text-center">{{ number_format($perf->avg_rating, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>2. SDG-Aligned Events Overview</h2>
    <table>
        <thead>
            <tr>
                <th>Organization</th>
                <th class="text-center">Total SDG Events</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sdgData as $orgsId => $data)
            <tr>
                <td>{{ $data['orgs_name'] }}</td>
                <td class="text-center">{{ $data['total_events'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>3. Financial Reporting Efficiency</h2>
    <table>
        <thead>
            <tr>
                <th>Organization</th>
                <th class="text-center">Total Reports</th>
                <th class="text-center">On-Time</th>
                <th class="text-center">Efficiency Rate</th>
            </tr>
        </thead>
        <tbody>
            @foreach($financialEfficiency as $eff)
            <tr>
                <td>{{ $eff->orgs_name }}</td>
                <td class="text-center">{{ $eff->total_reports }}</td>
                <td class="text-center">{{ $eff->on_time_reports }}</td>
                <td class="text-center">{{ $eff->efficiency_rate }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>4. Financial Overview</h2>
    <table>
        <thead>
            <tr>
                <th>Organization</th>
                <th class="text-right">Total Income</th>
                <th class="text-right">Total Expenses</th>
                <th class="text-right">Net Profit/Loss</th>
            </tr>
        </thead>
        <tbody>
            @foreach($financeOverview as $fin)
            <tr>
                <td>{{ $fin->orgs_name }}</td>
                <td class="text-right">₱{{ number_format($fin->total_income, 2) }}</td>
                <td class="text-right">₱{{ number_format($fin->total_expenses, 2) }}</td>
                <td class="text-right">₱{{ number_format($fin->net_profit, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
        <p>This report was automatically generated by the OrgSync System</p>
    </div>
</body>
</html>
