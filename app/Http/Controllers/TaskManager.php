<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Http\Request;

class TaskManager extends Controller
{
    public function listTask() {
        $tasks = Tasks::where('user_id', auth()->user()->id)->where('status', null)->paginate(4);
        return view('welcome', compact('tasks'));
    }
    public function addTask() {
        return view('task.add');
    }

    public function addTaskPost(Request $request) {
        $request->validate([
            'title' => 'required',
            'deadline' => 'required',
            'description' => 'required'

        ]);

        $task = new Tasks();
        $task->title = $request->title;
        $task->deadline = $request->deadline;
        $task->description = $request->description;
        $task->user_id = auth()->user()->id;

        if ($task->save()) {
            return redirect(route('home'))->with('success', 'Task created successfully!!11');
        }
        return redirect(route('task.add'))->with('error', 'Creating task is failed');
    }

    public function updateTaskStatus($id) {
        if (Tasks::where('id', $id)->update(['status' => 'completed'])) {
            return redirect(route('home'))->with('success', 'Task completed!!11');
        }
        return redirect(route('home'))->with('error', 'Task complete is failed!!11');
    }
    public function deleteTask($id) {
        if (Tasks::where('id', $id)->delete()) {
            return redirect(route('home'))->with('success', 'Task deleted!!11');
        }
        return redirect(route('home'))->with('error', 'Task delete is failed!!11');
    }


}
