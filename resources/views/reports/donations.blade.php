<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Donation Report</title>
    @include('reports._style')
</head>
<body>
    @if ($mode === 'print')
        <div class="toolbar no-print">
            <button type="button" onclick="window.print()">Print / Save as PDF</button>
            <a href="{{ route('reports.index') }}">Back to reports</a>
        </div>
    @endif

    <h1>Blood Donation Camp Portal &ndash; Donation Report</h1>
    <p class="meta">Generated {{ now()->format('d M Y, h:i A') }} &middot; {{ $donations->count() }} records @if ($filters !== '') &middot; {{ $filters }} @endif</p>

    <table>
        <thead>
            <tr><th>#</th><th>Donation ID</th><th>Donor</th><th>Camp</th><th>Date</th><th>Group</th><th>Units</th><th>Screening</th></tr>
        </thead>
        <tbody>
        @forelse ($donations as $donation)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $donation->donation_code }}</td>
                <td>{{ $donation->donor->full_name }}</td>
                <td>{{ $donation->camp->camp_name }}</td>
                <td>{{ $donation->donation_date->format('d M Y') }}</td>
                <td>{{ $donation->blood_group }}</td>
                <td>{{ $donation->units_collected }}</td>
                <td>{{ $donation->screening_label }}</td>
            </tr>
        @empty
            <tr><td colspan="8">No donation records match the selected filters.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p class="total">Total units in this report: {{ $donations->sum('units_collected') }}</p>
    <p class="footer">Screening status is recorded from the medical officer's report; the system does not decide eligibility.</p>
</body>
</html>
