<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Electricity Token Transaction Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Electricity Token Transaction Report</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>User Name</th>
                <th>Meter Number</th>
                <th>Package</th>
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
                <td>{{ $item->meter_number }}</td>
                <td>{{ $item->plnNominal->name }}</td>
                <td>{{ $item->plnNominal->nominal }}</td>
                <td><sup>Rp.</sup> {{ number_format($item->plnNominal->price, 0, ',', '.') }}</td>
                <td>{{ $item->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>