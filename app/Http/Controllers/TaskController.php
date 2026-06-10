<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->tasks();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderByRaw("FIELD(status, 'in_progress', 'pending', 'done')")
                       ->orderBy('deadline')
                       ->get();

        $stats = [
            'total'       => Auth::user()->tasks()->count(),
            'pending'     => Auth::user()->tasks()->where('status', 'pending')->count(),
            'in_progress' => Auth::user()->tasks()->where('status', 'in_progress')->count(),
            'done'        => Auth::user()->tasks()->where('status', 'done')->count(),
        ];

        return view('tasks.index', compact('tasks', 'stats'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|max:255',
            'description'      => 'nullable|string',
            'deadline'         => 'nullable|date',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        Auth::user()->tasks()->create([
            'title'            => $request->title,
            'description'      => $request->description,
            'status'           => 'pending',
            'deadline'         => $request->deadline,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task creat cu succes! 🎉');
    }

    public function edit(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $request->validate([
            'title'            => 'required|max:255',
            'description'      => 'nullable|string',
            'deadline'         => 'nullable|date',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        $task->update([
            'title'            => $request->title,
            'description'      => $request->description,
            'deadline'         => $request->deadline,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task actualizat! ✅');
    }

    // Trece task-ul la urmatorul status
    public function advance(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        if ($task->status === 'pending') {
            $task->update([
                'status'     => 'in_progress',
                'started_at' => now(),
            ]);
            $msg = '🔵 Task pornit! Succes!';
        } elseif ($task->status === 'in_progress') {
            $task->update([
                'status'       => 'done',
                'completed_at' => now(),
            ]);
            $msg = '✅ Task finalizat! Felicitări!';
        } else {
            $msg = 'Task-ul este deja finalizat.';
        }

        return redirect()->route('tasks.index')->with('success', $msg);
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task șters!');
    }
}