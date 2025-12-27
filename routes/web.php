<?php

use Illuminate\Support\Facades\Route;
use App\Models\Task;
use Illuminate\Http\Request;

// class Task
// {
//   public function __construct(
//     public int $id,
//     public string $title,
//     public string $description,
//     public ?string $long_description,
//     public bool $completed,
//     public string $created_at,
//     public string $updated_at
//   ) {
//   }
// }

// $tasks = [
//   new Task(
//     1,
//     'Buy groceries',
//     'Task 1 description',
//     'Task 1 long description',
//     false,
//     '2023-03-01 12:00:00',
//     '2023-03-01 12:00:00'
//   ),
//   new Task(
//     2,
//     'Sell old stuff',
//     'Task 2 description',
//     null,
//     false,
//     '2023-03-02 12:00:00',
//     '2023-03-02 12:00:00'
//   ),
//   new Task(
//     3,
//     'Learn programming',
//     'Task 3 description',
//     'Task 3 long description',
//     true,
//     '2023-03-03 12:00:00',
//     '2023-03-03 12:00:00'
//   ),
//   new Task(
//     4,
//     'Take dogs for a walk',
//     'Task 4 description',
//     null,
//     false,
//     '2023-03-04 12:00:00',
//     '2023-03-04 12:00:00'
//   ),
// ];



Route::view('/', 'welcome');

Route::get('/tasks', function () {
    return view('index', [
        'tasks' => Task::latest()->paginate(10)
    ]);
})->name('tasks.index');

Route::get('/tasks/{task}', function (Task $task) {
    return view('showTask', ['task' => $task]);
})->name('tasks.show');

Route::view('/tasks/create', 'createTask')->name('tasks.create');

Route::post('/tasks', function (Request $request) {
    $data = $request->validate([
        'title' => 'required|min:4',
        'description' => 'required|max:300',
        'long_description' => 'max:500'
    ]);

    $task = Task::create($data);

    return redirect()->route('tasks.show', ['task' => $task])->with('success', 'Task created successfully!');
})->name('tasks.store');

Route::get('/tasks/{task}/edit', function (Task $task) {
    return view('editTask', ['task' => $task]);
})->name('tasks.edit');

Route::put('/tasks/{task}', function (Request $request, Task $task) {
    $data = $request->validate([
        'title' => 'required|min:4',
        'description' => 'required|max:300',
        'long_description' => 'max:500'
    ]);

    $task->update($data);

    return redirect()->route('tasks.show', ['task' => $task])->with('success', 'Task updated successfully!');
})->name('tasks.update');

Route::delete('/tasks/{task}', function (Task $task) {
    $task->delete();

    return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
})->name('tasks.destroy');