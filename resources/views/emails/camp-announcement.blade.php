@extends('emails.layout')
@section('title', 'New blood donation camp')
@section('body')
    <p>A new blood donation camp has been planned in your area.</p>
    <p>
        <strong>{{ $camp->camp_name }}</strong><br>
        Venue: {{ $camp->location }}<br>
        Date: {{ $camp->camp_date->format('l, d F Y') }}<br>
        Time: {{ $camp->time_range }}<br>
        Contact: {{ $camp->organizer_name }}, {{ $camp->contact_number }}
    </p>
    <p>Please carry a photo ID. Medical staff at the camp decide who can donate on the day.</p>
@endsection
