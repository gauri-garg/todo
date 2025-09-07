@extends('layouts.main')

@section('content')
  @if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
<h2>create new task</h2>
<form action="{{ route('postnew') }}" method="POST">
    @csrf
<input type="text" name="name" placeholder="Name of your task">
 <input type="date" name="deadline">

    <select name="priority">
        <option value="Low">Low</option>
        <option value="Medium" selected>Medium</option>
        <option value="High">High</option>
    </select>
<button type="submit">Create</button>
</form>
  @if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
  @endif
@endsection