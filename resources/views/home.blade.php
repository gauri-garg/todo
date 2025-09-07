@extends('layouts.main')

@section('content')
<div class="container">
    <h3 style="text-align:center; margin-bottom:20px;">
        Here is your Todo List 
        <small><a href="{{route('getnew')}}" class="add-task-link">+ New Task</a></small>
    </h3>

    <ul class="todo-list">
        @foreach ($items as $item)
        <li class="todo-item">
            <form action="{{route('posthome')}}" method="POST" style="display:inline">
                @csrf
                <input type="checkbox" onclick="this.form.submit()" {{$item->done ? 'checked' : ''}}>
                <input type="hidden" name="id" value="{{$item->id}}">
                <span class="{{ $item->done ? 'task-done' : '' }}">{{ e($item->name) }}</span>
                <p>Deadline: {{ $item->deadline ?? 'No deadline' }}</p>
                 <p>Priority:
                   @if($item->priority === 'High')
                    <span style="color: red;">{{ $item->priority }}</span>
                @elseif($item->priority === 'Medium')
                    <span style="color: orange;">{{ $item->priority }}</span>
                @else
                    <span style="color: green;">{{ $item->priority }}</span>
                @endif
                </p>
                
            </form>

            <form action="{{ route('postdelete', $item->id) }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
            </form>
        </li>
        @endforeach
    </ul>

    <form action="{{route('logout')}}" method="POST" style="margin-top: 20px; text-align:center;">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>
@endsection
