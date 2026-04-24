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

        $todayTasks = Task::whereDate('due_date', '<=', $today)
                      ->where('status', 'ongoing')
                      ->get();

    $tomorrowTasks = Task::whereDate('due_date', $tomorrow)
                         ->where('status', 'ongoing')
                         ->get();

    $upcomingTasks = Task::whereDate('due_date', '>', $tomorrow)
                          ->where('status', 'ongoing')
                          ->orderBy('due_date', 'asc')
                          ->get();
        $completedTasks = Task::whereIn('status', ['completed', 'incomplete'])
                          ->latest('updated_at')
                          ->get();
        $notes = Note::orderBy('is_pinned', 'desc')->latest()->get();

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

public function togglePin(Note $note) {
    $note->update(['is_pinned' => !$note->is_pinned]);
    return back();
}
}