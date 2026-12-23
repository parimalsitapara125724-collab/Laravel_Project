@extends('emails.layout')
@section('title', 'Request to contact you')
@section('body')
    <p>Hello {{ $donor->full_name }},</p>
    <p>{{ $senderName }} would like you to get in touch about blood donation @if ($bloodGroup) ({{ $bloodGroup }} blood is needed)@endif.</p>
    <p style="border-left:4px solid #c1121f;padding-left:12px;">{{ $messageText }}</p>
    <p>Please call: <strong>{{ $senderPhone }}</strong></p>
    <p style="font-size:12px;color:#777;">Your phone number and e-mail address were not shared with the sender. You are free to ignore this message.</p>
@endsection
