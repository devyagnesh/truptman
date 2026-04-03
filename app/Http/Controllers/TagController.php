<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index()
    {
        try {
            return view('pages.tag.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }

    public function data(Request $request)
    {
        try {
            $query = Tag::query()->select(['id', 'name', 'slug', 'created_at']);
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            }
            $totalRecords = Tag::count();
            $filteredRecords = $query->count();
            $orderColumnIndex = $request->input('order.0.column', 0);
            $orderDir = $request->input('order.0.dir', 'asc');
            $columns = ['id', 'name', 'slug', 'created_at'];
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';
            $query->orderBy($orderColumn, $orderDir);
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $items = $query->skip($start)->take($length)->get();
            $data = $items->map(function ($tag, $index) use ($start) {
                return [
                    'DT_RowId' => 'row_' . $tag->id,
                    'serial' => $start + $index + 1,
                    'name' => e($tag->name),
                    'slug' => e($tag->slug),
                    'action' => '
                        <div class="d-flex gap-2">
                             <a href="/tags/' . $tag->id . '/edit" class="btn btn-sm btn-primary">
                                <span data-feather="edit" class="rui-icon rui-icon-stroke-1_5"></span> Edit
                            </a>
                            <button class="btn btn-sm btn-danger btn-delete"
                                    data-id="' . $tag->id . '">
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
        return view('pages.tag.create');
    }

    public function store(CreateTagRequest $request)
    {
        try {
            Tag::create([
                'name' => $request->name,
                'slug' => $request->slug,
            ]);
            return redirect()
                ->route('tags.index')
                ->with('success', 'Tag created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }

    public function edit(Tag $tag)
    {
        return view('pages.tag.edit', compact('tag'));
    }

    public function update(UpdateTagRequest $request, Tag $tag)
    {
        try {
            $tag->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
            ]);
            return redirect()->route('tags.index')->with('success', 'Tag updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }

    public function destroy(Request $request, Tag $tag)
    {
        try {
            if ($tag->posts()->exists()) {
                $message = 'This tag cannot be deleted because it is attached to one or more posts.';

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 422);
                }

                return redirect()->route('tags.index')->with('error', $message);
            }

            $tag->delete();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Tag deleted successfully.']);
            }

            return redirect()->route('tags.index')->with('success', 'Tag deleted successfully.');
        } catch (Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Something went wrong..!'], 500);
            }

            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }
}
