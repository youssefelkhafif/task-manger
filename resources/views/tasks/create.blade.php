@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-4">

    <h1 class="text-xl font-bold mb-4">Create Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="title" placeholder="Title"
            class="w-full border p-2 rounded" required>

        <textarea name="description" placeholder="Description"
            class="w-full border p-2 rounded"></textarea>

        <select name="assigned_to" class="w-full border p-2 rounded">
            @foreach($employees as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Save
        </button>
    </form>

</div>
@endsection