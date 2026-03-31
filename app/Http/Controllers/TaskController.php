<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    // list tasks
    public function index()
    {
        $user = Auth::user();

        if ($user->roles === 'manager') {
            $tasks = Task::with(['assignedTo', 'createdBy'])->latest()->get();
        } else {
            $tasks = Task::with(['createdBy'])
                ->where('assigned_to', $user->id)
                ->latest()
                ->get();
        }

        return view('tasks.index', compact('tasks'));
    }

    // show create form
    public function create()
    {
        $employees = User::where('roles', 'employee')->get();
        return view('tasks.create', compact('employees'));
    }

    // store task
    public function store(Request $request)
    {

        
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
        ]);
        

        Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'created_by'  => Auth::id(),
            'status'      => 'pending',
        ]);

        

        return redirect()->route('tasks.index')->with('success', 'Task created');
    }

    // edit form
    public function edit(Task $task)
    {
        $employees = User::where('roles', 'employee')->get();
        return view('tasks.edit', compact('task', 'employees'));
    }

    // update
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'status'      => 'required|in:pending,done',
        ]);

        $task->update($request->only([
            'title',
            'description',
            'assigned_to',
            'status'
        ]));

        return redirect()->route('tasks.index')->with('success', 'Task updated');
    }

    // mark done
    public function markDone(Task $task)
    {
        if ($task->assigned_to !== Auth::id()) {
            abort(403);
        }

        $task->update(['status' => 'done']);

        return redirect()->route('tasks.index')->with('success', 'Task done');
    }

    // delete
    public function destroy(Task $task)
    {   

        Gate::authorize('can_delete', $task);
        $task->delete();
        return redirect()->route('tasks.index');
    }
}