<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Donor Report</title>
    @include('reports._style')
</head>
<body>
    @if ($mode === 'print')
        <div class="toolbar no-print">
            <button type="button" onclick="window.print()">Print / Save as PDF</button>
            <a href="{{ route('reports.index') }}">Back to reports</a>
        </div>
    @endif

    <h1>Blood Donation Camp Portal &ndash; Donor Report</h1>
    <p class="meta">Generated {{ now()->format('d M Y, h:i A') }} &middot; {{ $donors->count() }} donors @if ($filters !== '') &middot; {{ $filters }} @endif</p>

    <table>
        <thead>
            <tr><th>#</th><th>Donor ID</th><th>Name</th><th>Group</th><th>Mobile</th><th>Gender</th><th>City</th><th>Last donation</th><th>Status</th></tr>
        </thead>
        <tbody>
        @forelse ($donors as $donor)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $donor->donor_code }}</td>
                <td>{{ $donor->full_name }}</td>
                <td>{{ $donor->blood_group }}</td>
                <td>{{ $donor->phone }}</td>
                <td>{{ $donor->gender }}</td>
                <td>{{ $donor->city }}</td>
                <td>{{ $donor->last_donation_date?->format('d M Y') ?? '-' }}</td>
                <td>{{ ucfirst($donor->approval_status) }}</td>
            </tr>
        @empty
            <tr><td colspan="9">No donors match the selected filters.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p class="footer">Contains personal data. Share only with authorised staff.</p>
</body>
</html>
