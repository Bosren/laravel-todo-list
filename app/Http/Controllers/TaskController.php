<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AuthorizesRequests;

    public function index()
    {
        $tasks = Auth::user()->tasks()->latest()->paginate(10);
        return view('tasks.index' , compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        Auth::user()->tasks()->create($request->all());

        return redirect()->back()->with('success', 'Tugas Telah Dibuat!');

    }


    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
         $this->authorize('update', $task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
{
    $this->authorize('update', $task);

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'required|date',
        'priority' => 'required|in:low,medium,high',
        'status' => 'required|in:pending,completed',
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
        'priority' => $request->priority,
        'status' => $request->status,
    ]);

    return redirect()->back()->with('success', 'Tugas Telah diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->back()->with('success', 'Tugas Telah Dihapus!');

    }

   public function toggle(Task $task)
{
    $this->authorize('update', $task);

    $task->update([
        'status' => $task->status === 'completed' ? 'pending' : 'completed'
    ]);

    return back()->with('success', 'Status tugas berhasil diubah!');
}


}
