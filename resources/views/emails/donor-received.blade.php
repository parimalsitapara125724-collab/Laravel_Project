@extends('emails.layout')
@section('title', 'Registration received')
@section('body')
    <p>Hello {{ $donor->full_name }},</p>
    <p>Thank you for registering as a blood donor. Your details are now waiting for approval by our team.</p>
    <p><strong>Reference:</strong> {{ $donor->donor_code }}<br><strong>Blood group:</strong> {{ $donor->blood_group }}<br><strong>City:</strong> {{ $donor->city }}</p>
    <p>We will contact you about upcoming camps in your city.</p>
@endsection
