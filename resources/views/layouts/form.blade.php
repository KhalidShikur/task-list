@extends('layouts.app')

@section('content')
    <style>
        .error {
            color: red;
            font-size: o.8rem;
        }
    </style>
    <form action="{{ isset($task) ? route('tasks.update', ['task' => $task]) : route('tasks.store') }}" method="post">
        @csrf
        @isset($task)
            @method('PUT')
        @endisset
        <fieldset>
            <legend>
                @isset($task)
                    Edit task
                @else
                    Create task
                @endisset
            </legend>
            <label for="title">Title : </label>
            <input type="text" name="title" id="title" value="{{ $task->title ?? old(key: 'title') }}">
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror<br><br>
            <label for="description">Description : </label>
            <textarea name="description" id="description" cols="30" rows="10">{{ $task->description ?? old('description') }}</textarea>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror<br><br>
            <label for="long_description">Long-Description : </label>
            <textarea name="long_description" id="long_description" cols="30" rows="10">{{ $task->long_description ?? old('long_description') }}</textarea>
            @error('long_description')
                <p class="error">{{ $message }}</p>
            @enderror<br><br><br>
            <input type="submit" value="{{ isset($task) ? "Update" : "Create" }}">
        </fieldset>
    </form>
@endsection