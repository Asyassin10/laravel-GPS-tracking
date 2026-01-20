<!DOCTYPE html>
<html>
<head>
    <title>Trips Export</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #333;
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
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>GPS Trips Export</h1>
    <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>Device</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Distance (km)</th>
                <th>Duration</th>
                <th>Avg Speed (km/h)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trips as $trip)
                <tr>
                    <td>{{ $trip->device->name }}</td>
                    <td>{{ $trip->begin ? $trip->begin->format('Y-m-d H:i') : 'N/A' }}</td>
                    <td>{{ $trip->end ? $trip->end->format('Y-m-d H:i') : 'N/A' }}</td>
                    <td>{{ number_format($trip->distance, 2) }}</td>
                    <td>{{ gmdate('H:i:s', $trip->duration) }}</td>
                    <td>{{ number_format($trip->avg_speed, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 20px;">Total Trips: {{ $trips->count() }}</p>
</body>
</html>
