@extends('layouts.main')

@section('content')
@if ($errors->any())
  <div style="color: red;">
    @foreach ($errors->all() as $error)
      <p>{{ $error }}</p>
    @endforeach
  </div>
@endif

<div class="form-box">
  <h2>Sign Up</h2>
  <form action="{{ route('postSignup') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Username" value="{{ old('name') }}">
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    <input type="password" name="password" placeholder="Password">
    <input type="password" name="password_confirmation" placeholder="Confirm Password">
    <input type="submit" value="Sign Up">
  </form>
  <p style="text-align:center; margin-top:10px;">
    Already have an account? <a href="{{ route('login') }}">Login</a>
  </p>
</div>
@endsection
