<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Profit &amp; Loss</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h1 {
            font-size: 14px;
            margin: 0 0 2px;
        }

        p.sub {
            margin: 0 0 12px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 4px 6px;
        }

        th {
            text-align: center;
        }

        td:not(:first-child),
        th:not(:first-child) {
            text-align: right;
        }

        td:first-child,
        th:first-child {
            text-align: left;
        }
    </style>
</head>

<body>
    <h1>Ledgerly &mdash; Laporan Profit / Loss</h1>
    <p class="sub">Periode {{ $report['start_month'] }} s/d {{ $report['end_month'] }}</p>

    @include('exports.profit-loss-table', ['report' => $report, 'formatted' => true])
</body>

</html>
