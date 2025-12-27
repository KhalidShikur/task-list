@extends('layouts.app')

@section('content')
    <a href="{{ route('tasks.create') }}"><h4>Create Task</h4></a>
    @forelse ($tasks as $task)
        <div>
            <a href="{{ route('tasks.show', ['task' => $task->id]) }}">
                <h4>{{ $task->title }}</h4>
            </a>
        </div>
    @empty
        <p>No tasks found.</p>
    @endforelse

    @if ($tasks->count())
        <div>
            {{ $tasks->links() }}
        </div>
    @endif
@endsection