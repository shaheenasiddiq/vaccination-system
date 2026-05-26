<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vaccination Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1a56db;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            color: #1a56db;
            margin: 0;
        }
        .header p {
            color: #666;
            margin: 5px 0 0;
        }
        .stats {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-box {
            flex: 1;
            padding: 12px;
            text-align: center;
            border-radius: 5px;
        }
        .stat-box h3 {
            font-size: 22px;
            margin: 0;
            color: white;
        }
        .stat-box p {
            margin: 3px 0 0;
            font-size: 11px;
            color: white;
        }
        .bg-blue { background: #1a56db; }
        .bg-green { background: #057a55; }
        .bg-yellow { background: #c27803; }
        .bg-red { background: #c81e1e; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background: #1a56db;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 12px;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }
        tr:nth-child(even) { background: #f9fafb; }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            color: white;
        }
        .badge-success { background: #057a55; }
        .badge-warning { background: #c27803; }
        .badge-danger { background: #c81e1e; }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #999;
            font-size: 11px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1> VacciTrack</h1>
        <p>Vaccination Management System — Official Report</p>
        <p>Generated on: {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <table style="width:100%; margin-bottom:20px; border:none;">
        <tr>
            <td style="background:#1a56db; color:white; padding:12px; text-align:center; border:none;">
                <div style="font-size:22px; font-weight:bold;">{{ $totalBookings }}</div>
                <div style="font-size:11px;">Total Bookings</div>
            </td>
            <td style="background:#057a55; color:white; padding:12px; text-align:center; border:none;">
                <div style="font-size:22px; font-weight:bold;">{{ $vaccinated }}</div>
                <div style="font-size:11px;">Vaccinated</div>
            </td>
            <td style="background:#c27803; color:white; padding:12px; text-align:center; border:none;">
                <div style="font-size:22px; font-weight:bold;">{{ $pending }}</div>
                <div style="font-size:11px;">Pending</div>
            </td>
            <td style="background:#c81e1e; color:white; padding:12px; text-align:center; border:none;">
                <div style="font-size:22px; font-weight:bold;">{{ $notVaccinated }}</div>
                <div style="font-size:11px;">Not Vaccinated</div>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Parent</th>
                <th>Child</th>
                <th>Vaccine</th>
                <th>Hospital</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->parent->name }}</td>
                    <td>{{ $booking->child->name }}</td>
                    <td>{{ $booking->vaccine->name }}</td>
                    <td>{{ $booking->hospital->name }}</td>
                    <td>{{ $booking->booking_date }}</td>
                    <td>
                        @if($booking->status == 'vaccinated')
                            <span class="badge badge-success">Vaccinated</span>
                        @elseif($booking->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-danger">Not Vaccinated</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">No records found!</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} VacciTrack — Vaccination Management System. All rights reserved.</p>
    </div>

</body>
</html>