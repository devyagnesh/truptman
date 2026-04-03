<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    public function index()
    {
        try {
            return view('pages.category.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }

    public function data(Request $request)
    {
        try {
            $query = Category::query()->select(['id', 'name', 'slug', 'created_at']);
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            }
            $totalRecords = Category::count();
            $filteredRecords = $query->count();
            $orderColumnIndex = $request->input('order.0.column', 0);
            $orderDir = $request->input('order.0.dir', 'asc');
            $columns = ['id', 'name', 'slug', 'created_at'];
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';
            $query->orderBy($orderColumn, $orderDir);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $items = $query->skip($start)->take($length)->get();
            $data = $items->map(function ($category, $index) use ($start) {
                return [
                    'DT_RowId' => 'row_' . $category->id,
                    'serial' => $start + $index + 1,
                    'name' => e($category->name),
                    'slug' => e($category->slug),
                    'action' => '
                        <div class="d-flex gap-2">
                             <a href="/categories/' . $category->id . '/edit" class="btn btn-sm btn-primary">
                                <span data-feather="edit" class="rui-icon rui-icon-stroke-1_5"></span> Edit
                            </a>
                            <button class="btn btn-sm btn-danger btn-delete"
                                    data-id="' . $category->id . '">
                                <span data-feather="trash" class="rui-icon rui-icon-stroke-1_5"></span> Delete
                            </button>
                        </div>
                    ',
                ];
            });

            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $data,
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => 'Something went wrong..!'], 500);
        }
    }

    public function create()
    {
        return view('pages.category.create');
    }

    public function store(CreateCategoryRequest $request)
    {
        try {
            Category::create([
                'name' => $request->name,
                'slug' => $request->slug,
            ]);
            return redirect()
                ->route('categories.index')
                ->with('success', 'Category created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }

    public function edit(Category $category)
    {
        return view('pages.category.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        try {
            $category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
            ]);
            return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }

    public function destroy(Request $request, Category $category)
    {
        try {
            if ($category->posts()->exists()) {
                $message = 'This category cannot be deleted because it has one or more posts.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 422);
                }
                return redirect()->route('categories.index')->with('error', $message);
            }

            $category->delete();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
            }

            return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
        } catch (Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Something went wrong..!'], 500);
            }
            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }
}
