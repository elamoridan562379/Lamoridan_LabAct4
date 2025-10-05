@extends('layouts.app')

@section('title', 'Registration successful')

@section('content')
<h1>Registration successful</h1>

<p>Here is the submitted data (displayed from the session):</p>

<ul>
  <li><strong>First name:</strong> {{ $data['first_name'] ?? '' }}</li>
  <li><strong>Last name:</strong> {{ $data['last_name'] ?? '' }}</li>
  <li><strong>Email:</strong> {{ $data['email'] ?? '' }}</li>
  <li><strong>Phone:</strong> {{ $data['phone'] ?? '—' }}</li>
  <li><strong>Address:</strong> {{ $data['address'] ?? '—' }}</li>
</ul>

<a href="{{ route('register.form') }}">Back to form</a>
@endsection
