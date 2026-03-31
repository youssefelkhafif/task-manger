@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Tasks</h1>

            @if (auth()->user()->roles === 'manager')
                <a href="{{ route('tasks.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                    + New Task
                </a>
            @endif
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-4">Title</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Assigned</th>
                        <th class="p-4 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($tasks as $task)
                        <tr class="hover:bg-gray-50 transition">

                            <!-- Title -->
                            <td class="p-4 font-medium text-gray-800">
                                {{ $task->title }}
                            </td>

                            <!-- Status -->
                            <td class="p-4">
                                @if ($task->status === 'done')
                                    <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">
                                        Done
                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-xs">
                                        Pending
                                    </span>
                                @endif
                            </td>

                            <!-- Assigned -->
                            <td class="p-4 text-gray-600">
                                {{ $task->assignedTo->name ?? '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="p-4">
                                <div class="flex justify-center gap-2">

                                    <!-- Done -->
                                    @if ($task->status !== 'done')
                                        <form action="{{ route('tasks.done', $task) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs">
                                                Done
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Manager -->
                                    @if (auth()->user()->roles === 'manager')
                                        @can('can_edit', $task)
                                            <a href="{{ route('tasks.edit', $task) }}"
                                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs">
                                                Edit
                                            </a>
                                        @endcan


                                        @can('can_delete', $task)
                                            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-6 text-gray-400">
                                No tasks found
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>
@endsection
