<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(){
        return Inertia::render('Tasks/Index',['tasks' => auth()->user()->tasks()->latest()->get(),]);

    }

    public function store(Request $request){
        $data = $request->validate([
          'title' => 'required|string|max:255',
        ]);

        $request->user()->tasks()->create($data);

        return redirect('/tasks');
    }

    public function update(Request $request, Task $task){
        abort_unless($task->user_id === $request->user()->id,403);

        $data = $request->validate([
          'title' => 'required|string|max:255',
        ]);

        $task->update($data);

        return redirect('/tasks');
    }

    public function destroy(Request $request, Task $task){
        abort_unless($task->user_id === $request->user()->id,403);

        $data = $request->validate([
          'title' => 'required|string|max:255',
        ]);

        $task->delete();

        return redirect('/tasks');
    }
}
