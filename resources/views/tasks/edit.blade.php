@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-4">

    <h1 class="text-xl font-bold mb-4">Edit Task</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $task->title }}"
            class="w-full border p-2 rounded" required>

        <textarea name="description"
            class="w-full border p-2 rounded">{{ $task->description }}</textarea>

        <select name="assigned_to" class="w-full border p-2 rounded">
            @foreach($employees  as $user)
                <option value="{{ $user->id }}"
                    {{ $task->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <button class="bg-yellow-500 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>

</div>
@endsection