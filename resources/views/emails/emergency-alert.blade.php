@extends('emails.layout')
@section('title', 'Emergency blood request')
@section('body')
    <p>Hello {{ $donor->full_name }},</p>
    <p><strong style="color:#c1121f;">{{ strtoupper($alert->urgency) }}:</strong>
        <strong>{{ $alert->blood_group }}</strong> blood is needed urgently near you ({{ $alert->units_required }} {{ $alert->units_required === 1 ? 'unit' : 'units' }}).</p>
    <p>
        Hospital: {{ $alert->hospital_name }}<br>
        Place: {{ collect([$alert->area, $alert->city, $alert->pin_code])->filter()->implode(', ') }}<br>
        @if ($alert->needed_by)Needed by: {{ $alert->needed_by->format('d M Y, h:i A') }}<br>@endif
        Contact: {{ $alert->contact_name }}, {{ $alert->contact_phone }}
    </p>
    @if ($alert->notes)<p>{{ $alert->notes }}</p>@endif
    <p>If you can help, please log in to your donor dashboard and answer this request. Only donate if you feel well and the usual gap since your last donation is over; the medical staff at the hospital make the final decision.</p>
    <p><a href="{{ route('donor.alerts') }}" style="background:#c1121f;color:#fff;padding:10px 18px;border-radius:4px;text-decoration:none;display:inline-block;">Open my emergency alerts</a></p>
    <p style="font-size:12px;color:#777;">You can switch these e-mails off in your donor dashboard under Notification preferences.</p>
@endsection
