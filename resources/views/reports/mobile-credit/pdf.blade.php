<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Mobile Topup Transaction Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Mobile Topup Transaction Report</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>User Name</th>
                <th>Phone Number</th>
                <th>Provider</th>
                <th>Nominal</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($report as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->phone_number }}</td>
                <td>{{ $item->provider->name }}</td>
                <td>{{ $item->nominal->amount }}</td>
                <td><sup>Rp.</sup> {{ number_format($item->nominal->price, 0, ',', '.') }}</td>
                <td>{{ $item->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>