<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Mail\PostPublishedMail;
use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        return view('pages.post.index');
    }

    public function data(Request $request)
    {
        try {
            $query = Post::query()
                ->with(['category:id,name', 'author:id,name', 'tags:id,name'])
                ->select(['id', 'title', 'status', 'published_at', 'category_id', 'user_id', 'slug']);

            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('tags', fn ($t) => $t->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('author', fn ($a) => $a->where('name', 'like', "%{$search}%"));
                });
            }

            $totalRecords = Post::count();
            $filteredRecords = (clone $query)->count();

            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = $request->input('order.0.dir', 'desc');
            $columns = ['id', 'title', 'category_id', 'tags', 'status', 'user_id', 'published_at'];
            $orderColumn = $columns[$orderColumnIndex] ?? 'id';

            if ($orderColumn === 'tags') {
                $query->orderBy('id', $orderDir);
            } else {
                $query->orderBy($orderColumn, $orderDir);
            }

            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);
            $items = $query->skip($start)->take($length)->get();

            $user = $request->user();
            $data = $items->map(function (Post $post, int $index) use ($start, $user) {
                $tagNames = $post->tags->pluck('name')->implode(', ');
                $canManage = $user && ($user->is_admin || $user->id === $post->user_id);
                $isLive = $post->isPubliclyVisible();

                $actions = '<div class="d-flex gap-2 flex-wrap">';
                if ($canManage) {
                    $actions .= '<a href="'.route('posts.edit', $post).'" class="btn btn-sm btn-primary">
                        <span data-feather="edit" class="rui-icon rui-icon-stroke-1_5"></span> Edit
                    </a>';
                }
                if ($isLive) {
                    $actions .= '<a href="'.route('blog.show', ['slug' => $post->slug]).'" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                        <span data-feather="external-link" class="rui-icon rui-icon-stroke-1_5"></span> Public
                    </a>';
                } elseif ($canManage) {
                    $actions .= '<a href="'.route('posts.preview', $post).'" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                        <span data-feather="eye" class="rui-icon rui-icon-stroke-1_5"></span> Preview
                    </a>';
                }
                if ($canManage) {
                    $actions .= '<button type="button" class="btn btn-sm btn-danger btn-delete-post" data-id="'.$post->id.'">
                        <span data-feather="trash" class="rui-icon rui-icon-stroke-1_5"></span> Delete
                    </button>';
                }
                if (! $canManage && ! $isLive) {
                    $actions .= '<span class="text-muted small">—</span>';
                }
                $actions .= '</div>';

                return [
                    'DT_RowId' => 'row_'.$post->id,
                    'serial' => $start + $index + 1,
                    'title' => e($post->title),
                    'category' => e($post->category->name ?? ''),
                    'tags' => e($tagNames ?: '—'),
                    'status' => e($this->formatStatusLabel($post)),
                    'author' => e($post->author->name ?? ''),
                    'published_at' => $post->published_at
                        ? e($post->published_at->format('Y-m-d H:i'))
                        : '—',
                    'action' => $actions,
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
        return view('pages.post.create', [
            'categories' => \App\Models\Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => \App\Models\Tag::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StorePostRequest $request)
    {
        try {
            $validated = $request->validated();
            $tagIds = $validated['tags'] ?? [];
            unset($validated['tags']);

            $validated['user_id'] = $request->user()->id;
            $validated['slug'] = Str::slug($validated['slug']);
            $validated = $this->finalizePublicationFields($validated);

            if ($request->hasFile('thumbnail')) {
                $validated['thumbnail_path'] = $request->file('thumbnail')->store('post-thumbnails', 'public');
            }
            unset($validated['thumbnail']);

            $post = DB::transaction(function () use ($validated, $tagIds) {
                $post = Post::create($validated);
                $post->tags()->sync($tagIds);

                return $post->load('author');
            });

            if ($this->shouldSendPublishNotification(null, $post)) {
                Mail::to($post->author->email)->send(new PostPublishedMail($post));
            }

            return redirect()
                ->route('posts.index')
                ->with('success', 'Post created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong..!');
        }
    }
    public function preview(Post $post)
    {
        $this->authorize('update', $post);

        $post->load(['author:id,name', 'category:id,name', 'tags:id,name,slug']);

        return view('pages.blog.show', [
            'post' => $post,
            'previewMode' => true,
        ]);
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        return view('pages.post.edit', [
            'post' => $post->load('tags'),
            'categories' => \App\Models\Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => \App\Models\Tag::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        try {
            $previousStatus = $post->status;
            $validated = $request->validated();
            $tagIds = $validated['tags'] ?? [];
            unset($validated['tags']);

            $validated['slug'] = Str::slug($validated['slug']);
            $validated = $this->finalizePublicationFields($validated);

            if ($request->hasFile('thumbnail')) {
                if ($post->thumbnail_path) {
                    Storage::disk('public')->delete($post->thumbnail_path);
                }
                $validated['thumbnail_path'] = $request->file('thumbnail')->store('post-thumbnails', 'public');
            }
            unset($validated['thumbnail']);

            DB::transaction(function () use ($post, $validated, $tagIds) {
                $post->update($validated);
                $post->tags()->sync($tagIds);
            });

            $post->refresh()->load('author');

            if ($this->shouldSendPublishNotification($previousStatus, $post)) {
                Mail::to($post->author->email)->send(new PostPublishedMail($post));
            }

            return redirect()
                ->route('posts.index')
                ->with('success', 'Post updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong..!');
        }
    }

    public function destroy(Request $request, Post $post)
    {
        $this->authorize('delete', $post);

        try {
            if ($post->thumbnail_path) {
                Storage::disk('public')->delete($post->thumbnail_path);
            }
            $post->delete();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Post deleted successfully.']);
            }

            return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
        } catch (Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Something went wrong..!'], 500);
            }

            return redirect()->back()->with('error', 'Something went wrong..!');
        }
    }

    private function shouldSendPublishNotification(?string $previousStatus, Post $post): bool
    {
        if ($post->status !== Post::STATUS_PUBLISHED) {
            return false;
        }

        if ($previousStatus === null) {
            return true;
        }

        return $previousStatus === Post::STATUS_DRAFT;
    }
    private function finalizePublicationFields(array $validated): array
    {
        if (($validated['status'] ?? '') !== Post::STATUS_PUBLISHED) {
            return $validated;
        }

        if (empty($validated['published_at'])) {
            $validated['published_at'] = now();

            return $validated;
        }

        $validated['published_at'] = Carbon::parse($validated['published_at'], config('app.timezone'));

        return $validated;
    }
    private function formatStatusLabel(Post $post): string
    {
        if ($post->status !== Post::STATUS_PUBLISHED) {
            return ucfirst($post->status);
        }

        if (! $post->isPubliclyVisible() && $post->published_at) {
            return 'Published (scheduled '.$post->published_at->timezone(config('app.timezone'))->format('Y-m-d H:i').')';
        }

        return 'Published';
    }
}
