@extends('layouts.main')

@section('content')
   @if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if (session('error'))
    <div style="color: red;">
        {{ session('error') }}
    </div>
@endif

<div class="form-box">
    <h2>Sign In</h2>
  <form action="{{ route('postLogin') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Username" >
        <input type="password" name="password" placeholder="Password">
        <input type="submit" value="Sign In">
    </form>
  
</div>
@endsection
