@extends('layouts.app')

@section('title', 'Register')

@section('content')
<h1>Register</h1>

@if ($errors->any())
  <div class="flash" style="background:#fff4e6;border-color:#ffd89b">
    <strong>There are errors in the form. Please fix them below.</strong>
  </div>
@endif

<form method="POST" action="{{ route('register.submit') }}">
  @csrf

  <div class="field">
    <label for="first_name">First name</label>
    <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}">
    @error('first_name') <div class="error">{{ $message }}</div> @enderror
  </div>

  <div class="field">
    <label for="last_name">Last name</label>
    <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}">
    @error('last_name') <div class="error">{{ $message }}</div> @enderror
  </div>

  <div class="field">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}">
    @error('email') <div class="error">{{ $message }}</div> @enderror
  </div>

  <div class="field">
    <label for="phone">Phone (optional)</label>
    <input id="phone" name="phone" type="text" value="{{ old('phone') }}">
    @error('phone') <div class="error">{{ $message }}</div> @enderror
  </div>

  <div class="field">
    <label for="address">Address (optional)</label>
    <textarea id="address" name="address" rows="3">{{ old('address') }}</textarea>
    @error('address') <div class="error">{{ $message }}</div> @enderror
  </div>

  <div class="field">
    <label for="password">Password</label>
    <input id="password" name="password" type="password">
    @error('password') <div class="error">{{ $message }}</div> @enderror
  </div>

  <div class="field">
    <label for="password_confirmation">Confirm password</label>
    <input id="password_confirmation" name="password_confirmation" type="password">
  </div>

  <button type="submit">Register</button>
</form>
@endsection
