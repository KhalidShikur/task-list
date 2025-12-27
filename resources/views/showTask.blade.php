@extends('layouts.app')

@section('content')
    @if (isset($task))
        <div>
            <h2>{{ $task->title }}</h2>
            <p>{{ $task->description }}</p>
            <p>{{ $task->long_description }}</p>
            <p>{{ $task->created_at }}</p>
            <p>{{ $task->updated_at }}</p>
        </div>
        <div>
            <a href="{{ route('tasks.edit', ['task' => $task]) }}">Edit</a><br>
            <form action="{{ route('tasks.destroy', ['task' => $task]) }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="submit" value="Delete">
            </form>
        </div>
    @endif
@endsection