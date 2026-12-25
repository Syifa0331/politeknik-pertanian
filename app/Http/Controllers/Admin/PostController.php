<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostType;
use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Post::class);

        return $this->listing($request);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $data = $request->validated();
        $type = PostType::from($data['type']);

        $post = new Post();
        $post->fill([
            'user_id' => $request->user()->id,
            'type' => $type,
            'title' => $data['title'],
            'category' => filled($data['category'] ?? null)
                ? $data['category']
                : ($type === PostType::Pengumuman ? 'Pengumuman' : null),
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'image_alt' => $data['image_alt'] ?? null,
            'author_name' => filled($data['author_name'] ?? null)
                ? $data['author_name']
                : $request->user()->name,
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        $this->syncUploadedImage($post, $request, 'posts');
        $post->save();

        return redirect()
            ->route('admin.posts.index', ['type' => $type->value])
            ->with('status', $type === PostType::Berita
                ? 'Berita berhasil disimpan.'
                : 'Pengumuman berhasil disimpan.');
    }

    public function edit(Request $request, Post $post): View
    {
        Gate::authorize('update', $post);

        return $this->listing($request, $post);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $data = $request->validated();

        $post->fill([
            'title' => $data['title'],
            'category' => filled($data['category'] ?? null)
                ? $data['category']
                : ($post->type === PostType::Pengumuman ? 'Pengumuman' : null),
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'image_alt' => $data['image_alt'] ?? null,
            'author_name' => filled($data['author_name'] ?? null)
                ? $data['author_name']
                : $post->author_name,
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        $this->syncUploadedImage($post, $request, 'posts');
        $post->save();

        return redirect()
            ->route('admin.posts.index', ['type' => $post->type->value])
            ->with('status', 'Postingan berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $type = $post->type->value;
        $post->delete();

        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('status', 'Postingan berhasil dihapus.');
    }

    private function listing(Request $request, ?Post $editing = null): View
    {
        $type = $editing?->type
            ?? PostType::tryFrom((string) $request->query('type', 'berita'))
            ?? PostType::Berita;

        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $posts = Post::query()
            ->where('type', $type->value)
            ->with('author')
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('title', $term)
                        ->orWhereLike('category', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('author_name', $term);
                });
            })
            ->latestPublished()
            ->paginate(8)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'editing' => $editing,
            'type' => $type,
            'q' => $q,
            'categories' => ['Akademik', 'Kemitraan', 'Unit Usaha', 'Kemahasiswaan', 'Pengumuman'],
        ]);
    }

    private function resolvePublishedAt(Request $request): ?string
    {
        $status = $request->input('status');

        if ($status === 'draf') {
            return null;
        }

        $date = $request->input('published_at');

        if (is_string($date) && trim($date) !== '') {
            return Carbon::parse($date)->toDateString();
        }

        return $status === 'terbit' ? today()->toDateString() : null;
    }
}
