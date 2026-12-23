@extends('emails.layout')
@section('title', 'New donor registration')
@section('body')
    <p>A new donor registered on the public page and is <strong>pending approval</strong>.</p>
    <p><strong>{{ $donor->donor_code }}</strong> {{ $donor->full_name }}, {{ $donor->blood_group }}, {{ $donor->city }}</p>
    <p>Open the Donors page in the portal and approve or reject the registration.</p>
@endsection
