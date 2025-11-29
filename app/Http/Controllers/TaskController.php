<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    use AuthorizesRequests;
    //@desc Display all tasks
    //@route GET /tasks
    public function index(): View
    {

        $user  = Auth::user();
        $tasks = Task::with(['user', 'category'])
            ->when($user->role !== 'admin', function ($query) use ($user) {
                $query->where('user_id', $user->id); // normal user only sees their own tasks
            })->latest()->paginate(5);
        return view('tasks.index', compact('tasks'));
    }

    //@desc Show create Tasks form
    //@route GET /tasks/create
    public function create(): View
    {
        $this->authorize('create', Task::class);
        $categories = Category::pluck('name', 'id'); // returns [id => name]
        return view('tasks.create', compact('categories'));
    }

    //@desc Save a new
    //@route GET /tasks/create
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Task::class);
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer',
            'status'      => 'required|string',
            'priority'    => 'required|string',
            'due_date'    => 'nullable|date',
        ]);
        // this new constrctor approch is useful when model needs to set extra fields along with own attributes.
        $task          = new Task($validatedData);
        $task->user_id = auth()->id();
        $task->save();

        return Redirect()->route('tasks.index')->with('success', 'Task is added successfully');
    }

    //@desc show a task
    //@route GET /tasks/{id}
    public function show($id): View
    {
        $task = Task::with(['user', 'category'])->findOrFail($id);
        $this->authorize('view', $task);
        return view('tasks.show', compact('task'));
    }

    //@desc Editing the task
    //@route GET /tasks/{id}/edit
    public function edit(Task $task): View
    {
        $this->authorize('update', $task);
        $categories = Category::pluck('name', 'id'); // returns [id => name]
        return view('tasks.edit', compact('categories', 'task'));
    }

    //@desc Update the task
    //@route PUT /tasks/{id}
    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer',
            'status'      => 'required|string',
            'priority'    => 'required|string',
            'due_date'    => 'nullable|date',
        ]);

        $task->update($validatedData);

        return redirect()->route('tasks.show', $task->id)->with('success', 'Task updated succesfully.');
    }

    //@desc Delete the task
    //@route DELETE /tasks/{id}
    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        $task->delete();
        return Redirect()->route('tasks.index')->with('success', 'Task deleted successfuly.');
    }

    //@desc Search Tasks
    //@route GET /tasks/search
    public function search(Request $request): View
    {

        $keywords = strtolower($request->input('keywords'));
        // Detect if the input is a date
        $date = null;
        if (strtotime($keywords)) {
            $date = date('Y-m-d', strtotime($keywords));
        }

        //getting a query builder instance of Task Model with egar loading
        $query = Task::query()->with(['user', 'category']);

        if ($keywords) {
            //query->where(...) when called it passes a closure
            //$q the query builder instance as parameter, laravel passes it internally
            //importing $kewords form the parent scope using use($keywords) so that it can be used inside closure.
            // whereRaw('LOWER(title) like ?', ['%'. $keywords. '%']) is similar to whereRaw('LOWER(title) LIKE '%New York%')
            $query->where(function ($q) use ($keywords, $date) {
                //search task fields
                $q->whereRaw('LOWER(title) like ?', ['%' . $keywords . '%'])
                    ->orWhereRaw('LOWER(description) like ?', ['%' . $keywords . '%'])
                    ->orWhereRaw('LOWER(status) like ?', ['%' . $keywords . '%'])
                    ->orWhereRaw('LOWER(priority) like ?', ['%' . $keywords . '%']);

                //search task due date
                if ($date) {
                    $q->orWhereDate('due_date', $date);
                }

            });

            // Search user name
            $query->orWhereHas('user', function ($q) use ($keywords) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . $keywords . '%']);
            });
            // Search category name
            $query->orWhereHas('category', function ($q) use ($keywords) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . $keywords . '%']);
            });
        }

        $tasks = $query->paginate(6);

        session()->flash('success', 'Search completed. Here are your results.');
        return view('tasks.index', compact('tasks'));

    }

}
