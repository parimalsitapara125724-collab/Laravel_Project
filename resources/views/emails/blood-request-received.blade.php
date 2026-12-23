@extends('emails.layout')
@section('title', 'Blood request received')
@section('body')
    <p>Hello {{ $bloodRequest->requester_name }},</p>
    <p>We received your request for <strong>{{ $bloodRequest->units_needed }} unit(s) of {{ $bloodRequest->blood_group }}</strong>,
       needed by {{ $bloodRequest->required_by->format('d M Y') }}.</p>
    <p><strong>Reference:</strong> {{ $bloodRequest->request_code }}</p>
    <p>Our team will call you on {{ $bloodRequest->contact_phone }}. We cannot promise that blood is available.
       In an emergency please also contact the hospital or a blood bank directly.</p>
@endsection
