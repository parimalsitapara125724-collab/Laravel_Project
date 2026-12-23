@extends('emails.layout')
@section('title', 'New blood request')
@section('body')
    <p>A new blood request arrived from the public form.</p>
    <p>
        <strong>{{ $bloodRequest->request_code }}</strong>: {{ $bloodRequest->blood_group }}, {{ $bloodRequest->units_needed }} unit(s),
        urgency <strong>{{ $bloodRequest->urgency }}</strong>, needed by {{ $bloodRequest->required_by->format('d M Y') }}<br>
        Requested by: {{ $bloodRequest->requester_name }} ({{ $bloodRequest->requester_type }}), {{ $bloodRequest->city }}<br>
        Phone: {{ $bloodRequest->contact_phone }}
    </p>
    <p>Open Blood Requests in the portal to review it.</p>
@endsection
