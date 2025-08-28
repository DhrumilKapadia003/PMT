<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Audit Logs Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Event</th>
                <th>Model</th>
                <th>Old Values</th>
                <th>New Values</th>
                <th>IP Address</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($audits as $audit)
                <tr>
                    <td>{{ $audit->id }}</td>
                    <td>{{ $audit->user ? $audit->user->first_name : 'N/A' }}</td>
                    <td>{{ ucfirst($audit->event) }}</td>
                    <td>{{ class_basename($audit->auditable_type) }}</td>
                    <td>{{ json_encode($audit->old_values) }}</td>
                    <td>{{ json_encode($audit->new_values) }}</td>
                    <td>{{ $audit->ip_address }}</td>
                    <td>{{ \Carbon\Carbon::parse($audit->created_at)->format('d-m-Y H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
