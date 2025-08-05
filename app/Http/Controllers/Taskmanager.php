<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Taskmanager extends Controller
{

    public function tasklist()
    {
        $userId = Auth::id();
        $tasks = Task::where('user_id', $userId)
            ->where('status', null)
            ->paginate(3);

        return view('welcome', compact('tasks'));
    }


    public function addtask()
    {
        return view('tasks.add');
    }


    public function addtaskpost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'deadline' => 'required|date',
            'description' => 'required|string'
        ]);

        $task = new Task();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->deadline = $request->deadline;
        $task->user_id = Auth::id();

        if ($task->save()) {
            return redirect()->route('tasks.list')->with('success', 'Task added successfully!');
        }

        return redirect()->route('tasks.list')->with('error', 'Failed to add task.');
    }


    public function updateTaskStatus($id)
    {
        $updated = Task::where('id', $id)
            ->where('user_id', Auth::id())
            ->update(['status' => 'completed']);

        if ($updated) {
            return redirect()->route('home')->with('success', 'Task completed');
        }

        return redirect()->route('home')->with('error', 'Error occurred while updating, try again');
    }

    public function deleteTask($id)
    {
        $deleted = Task::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        if ($deleted) {
            return redirect()->route('home')->with('success', 'Task deleted successfully');
        }

        return redirect()->route('home')->with('error', 'Error occurred while deleting, try again');
    }
}
