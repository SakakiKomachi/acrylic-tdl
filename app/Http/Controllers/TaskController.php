<?php

namespace App\Http\Controllers;
use App\Models\Note;
use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $todayTasks = Task::whereDate('due_date', '<=', $today)->where('status', '!=', 'completed')->get();
        $tomorrowTasks = Task::whereDate('due_date', $tomorrow)->where('status', '!=', 'completed')->get();

        $upcomingTasks = Task::whereDate('due_date', '>', $tomorrow)->where('status', '!=', 'completed')->orderBy('due_date', 'asc')->get();
        $completedTasks = Task::where('status', 'completed')->latest()->get();
        $notes = Note::latest()->get();

        return view('tasks.index', compact('todayTasks', 'upcomingTasks', 'tomorrowTasks', 'completedTasks', 'notes'));
    }

    public function store(Request $request)
    {
        Task::create($request->all());
        return redirect()->back();
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->all());
        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }

    public function storeNote(Request $request)
{
    $request->validate(['content' => 'required']);
    Note::create($request->all());
    return redirect()->back();
}




public function destroyNote(Note $note)
{
    $note->delete();
    return redirect()->back();
}
}
