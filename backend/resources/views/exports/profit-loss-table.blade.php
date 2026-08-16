@php
    $periods = $report['periods'];
    $fmt = fn($v) => $formatted ?? false ? number_format($v, 0, ',', '.') : $v;
@endphp

<table>
    <thead>
        <tr>
            <th style="background-color:#FFFF00; font-weight:bold;">Category</th>
            @foreach ($periods as $period)
                <th style="background-color:#FFFF00; font-weight:bold;">{{ $period }}</th>
            @endforeach
            <th style="background-color:#FFFF00; font-weight:bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($report['sections']['income']['rows'] as $row)
            <tr>
                <td style="background-color:#C6EFCE;">{{ $row['category'] }}</td>
                @foreach ($periods as $period)
                    <td style="background-color:#C6EFCE;">{{ $fmt($row['amounts'][$period]) }}</td>
                @endforeach
                <td style="background-color:#C6EFCE;">{{ $fmt($row['total']) }}</td>
            </tr>
        @endforeach

        <tr>
            <td style="background-color:#A9D08E; font-weight:bold;">Total Income</td>
            @foreach ($periods as $period)
                <td style="background-color:#A9D08E; font-weight:bold;">
                    {{ $fmt($report['sections']['income']['total']['amounts'][$period]) }}</td>
            @endforeach
            <td style="background-color:#A9D08E; font-weight:bold;">
                {{ $fmt($report['sections']['income']['total']['total']) }}</td>
        </tr>

        @foreach ($report['sections']['expense']['rows'] as $row)
            <tr>
                <td style="background-color:#FCE4D6;">{{ $row['category'] }}</td>
                @foreach ($periods as $period)
                    <td style="background-color:#FCE4D6;">{{ $fmt($row['amounts'][$period]) }}</td>
                @endforeach
                <td style="background-color:#FCE4D6;">{{ $fmt($row['total']) }}</td>
            </tr>
        @endforeach

        <tr>
            <td style="background-color:#F4B183; font-weight:bold;">Total Expense</td>
            @foreach ($periods as $period)
                <td style="background-color:#F4B183; font-weight:bold;">
                    {{ $fmt($report['sections']['expense']['total']['amounts'][$period]) }}</td>
            @endforeach
            <td style="background-color:#F4B183; font-weight:bold;">
                {{ $fmt($report['sections']['expense']['total']['total']) }}</td>
        </tr>

        <tr>
            <td style="font-weight:bold;">Net Income</td>
            @foreach ($periods as $period)
                <td style="font-weight:bold;">{{ $fmt($report['net_income']['amounts'][$period]) }}</td>
            @endforeach
            <td style="font-weight:bold;">{{ $fmt($report['net_income']['total']) }}</td>
        </tr>
    </tbody>
</table>
