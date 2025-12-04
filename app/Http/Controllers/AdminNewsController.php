<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Support\ImageGen;

class AdminNewsController extends Controller
{
    public function index()
    {
        $news = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $supportsCategory = $this->supportsCategory();

        return view('admin.news.form', [
            'post' => new News(),
            'categories' => $supportsCategory ? $this->categoryOptions() : collect(),
            'supportsCategory' => $supportsCategory,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['nullable','string'],
            'status' => ['required','in:draft,published'],
            'published_at' => ['nullable','date'],
            'image' => ['nullable','image','max:3072'],
            'category_id' => ['nullable','integer','exists:news_categories,id'],
        ]);

        if ($this->supportsCategory()) {
            $category = !empty($data['category_id']) ? NewsCategory::find($data['category_id']) : null;
            $data['category'] = $category?->name;
        } else {
            unset($data['category']);
        }
        unset($data['category_id']);

        $slug = Str::slug($data['title']);
        if (News::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }
        $data['slug'] = $slug;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request, $slug);
        } else {
            $data['image'] = ImageGen::newsThumb($data['title'], $slug);
        }

        $post = News::create($data);

        return redirect()
            ->route('admin.news.edit', $post->id)
            ->with('success', 'Notícia criada.');
    }

    public function edit(News $news)
    {
        $supportsCategory = $this->supportsCategory();

        return view('admin.news.form', [
            'post' => $news,
            'categories' => $supportsCategory ? $this->categoryOptions() : collect(),
            'supportsCategory' => $supportsCategory,
        ]);
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['nullable','string'],
            'status' => ['required','in:draft,published'],
            'published_at' => ['nullable','date'],
            'image' => ['nullable','image','max:3072'],
            'category_id' => ['nullable','integer','exists:news_categories,id'],
        ]);

        if ($this->supportsCategory()) {
            $category = !empty($data['category_id']) ? NewsCategory::find($data['category_id']) : null;
            $data['category'] = $category?->name;
        } else {
            unset($data['category']);
        }
        unset($data['category_id']);

        if ($news->title !== $data['title']) {
            $slug = Str::slug($data['title']);
            if (News::where('slug', $slug)->where('id', '!=', $news->id)->exists()) {
                $slug .= '-' . Str::random(4);
            }
            $data['slug'] = $slug;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request, $data['slug'] ?? $news->slug);
        }

        $news->update($data);

        return back()->with('success', 'Notícia atualizada.');
    }

    public function destroy(News $news)
    {
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Notícia removida.');
    }

    private function storeImage(Request $request, string $slug): string
    {
        $dir = public_path('uploads/news');
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension());
        $name = $slug . '-' . now()->format('YmdHis') . '.' . $ext;
        $file->move($dir, $name);

        return 'uploads/news/' . $name;
    }

    private function categoryOptions()
    {
        return NewsCategory::query()
            ->orderBy('name')
            ->get();
    }

    private function supportsCategory(): bool
    {
        static $cache = null;

        if ($cache !== null) {
            return $cache;
        }

        try {
            return $cache = Schema::hasTable('news_categories') && Schema::hasColumn('news', 'category');
        } catch (\Throwable $e) {
            return $cache = false;
        }
    }
}

