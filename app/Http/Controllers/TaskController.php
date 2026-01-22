<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::all();
        $projectId = $request->get('project_id');

        $tasks = Task::when($projectId, fn ($q) => $q->where('project_id', $projectId))
            ->orderBy('priority')
            ->get();

        return view('tasks.index', compact('tasks', 'projects', 'projectId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $data['priority'] = Task::where('project_id', $data['project_id'])->max('priority') + 1;

        Task::create($data);

        return back();
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->validate([
            'name' => 'required|string|max:255',
        ]));

        return back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }

    public function reorder(Request $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->order as $index => $id) {
                Task::whereId($id)->update(['priority' => $index + 1]);
            }
        });

        return response()->json(['status' => 'ok']);
    }
}
