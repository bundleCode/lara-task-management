<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    use AuthorizesRequests;
    //@desc Display all task categories
    //@route GET /categories
    public function index(): View
    {
        $categories = Category::with('tasks')->latest()->paginate(4);
        return view('category.index', compact('categories'));
    }

    //@desc Show create category form
    //@route GET /categories/create
    public function create(): View
    {
        $this->authorize('create', Category::class);
        return view('category.create');
    }

    //@desc Store new Category to database
    //@route POST /categories
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Category::class);
        $validatedData = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        //generate slug from category name.
        $validatedData['slug'] = Str::slug($validatedData['name'], '-');

        Category::create($validatedData);

        return redirect()->route('categories.index')->with('success', 'Category added successfully!');
    }

    //@desc show a category
    //@route GET /categories/{category}
    public function show(Category $category): View
    {
        $category->load('tasks'); // eager load tasks
        return view('category.show', compact('category'));
    }

    //@desc Edit a Category
    //@route GET /categories/{$category}/edit
    public function edit(Category $category): View
    {
        $this->authorize('update', $category);
        return view('category.edit', compact('category'));
    }

    //@desc update category
    //@route PUT categories/{$category}
    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);
        $validatedData = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        //generate slug from category name.
        $validatedData['slug'] = Str::slug($validatedData['name'], '-');

        $category->update($validatedData);

        return redirect()->route('categories.index')->with('success', 'Category Updated successfully!');
    }

    //@desc Delete Category
    //@Route  DELETE categories/{$category}
    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category Deleted successfully!');
    }
}
