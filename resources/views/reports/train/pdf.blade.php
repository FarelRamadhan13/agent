<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bus Transaction Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Bus Transaction Report</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Datetime</th>
                <th>User Name</th>
                <th>Train</th>
                <th>Route</th>
                <th>Total Person</th>
                <th>Total Price</th>
                <th>Payment Method</th>
                <th>Payment Status</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($report as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->schedule->train->name }}</td>
                <td>
                    {{ $item->schedule->departureStation->name }} -> {{ $item->schedule->arrivalStation->name }}
                </td>
                <td>{{ $item->total_passengers }}</td>
                <td><sup>Rp.</sup> {{ number_format($item->total_price, 0, ',', '.') }}</td>
                <td>{{ $item->payment_method }}</td>
                <td>{{ $item->payment_status }}</td>
                <td>{{ $item->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>