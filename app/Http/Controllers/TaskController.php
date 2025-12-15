<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function getTasks()
    {
        $tasks = Task::all();
        return response()->json($tasks);
    }

    public function getTask($id)
    {
        $task = Task::find($id);
        return response()->json($task);
    }

    public function create(Request $request)
    {
        $task = Task::create($request->all());
        Log::info('Task created: ' . $task->id);
        return response()->json($task, 201);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());
        Log::info('Task updated: ' . $task->id);
        return response()->json($task, 200);
    }

    public function delete(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
        Log::info('Task deleted: ' . $task->id);
        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }
}
