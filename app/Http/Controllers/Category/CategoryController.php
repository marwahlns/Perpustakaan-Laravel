<?php
namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $title = "Category";
        $query = Category::query()->whereNull('deleted_at');

        if (Auth::check()) {
            $user = Auth::user();

            $categoryQuery = $query;

            if ($request->has('search')) {
                $search = $request->input('search');
                $categoryQuery->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhereHas('user', function($q2) use ($search) {
                          $q2->where('name', 'like', "%{$search}%");
                      });
                });
            }

            $category = $categoryQuery->get();

            return view('category.index', compact('title', 'category'));
        } else {
            return redirect()->route('login')->withErrors('You must be logged in to view category.');
        }
    }

    public function create()
    {
        $title = "Create Category";
        return view('category.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('category.index')
                         ->with('success', 'Category successfully added.');
    }

    public function edit($id)
    {
        $title = 'Edit Category';
        $category = Category::whereNull('deleted_at')->findOrFail($id);
    
        return view('category.edit', compact('title', 'category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::whereNull('deleted_at')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->input('name'),
        ]);

        return redirect()->route('category.index')
                         ->with('success', 'Category successfully updated.');
    }

    public function destroy($id)
    {
        $category = Category::whereNull('deleted_at')->findOrFail($id);

        if (Book::where('id', $id)->exists()) {
            return redirect()->route('category.index')
                             ->with('error', 'Category cannot be deleted because it is used in books.');
        }

        $category->delete();

        return redirect()->route('category.index')
                         ->with('success', 'Category successfully deleted.');
    }
}