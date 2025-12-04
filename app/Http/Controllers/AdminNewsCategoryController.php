<?php

namespace App\Http\Controllers;

use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminNewsCategoryController extends Controller
{
    public function index()
    {
        if (!$this->hasTable()) {
            return view('admin.news-categories.missing');
        }

        $categories = NewsCategory::query()
            ->orderBy('name')
            ->paginate(15);

        return view('admin.news-categories.index', compact('categories'));
    }

    public function create()
    {
        if (!$this->hasTable()) {
            return redirect()
                ->route('admin.news-categories.index')
                ->with('error', 'Execute as migrations antes de gerenciar categorias.');
        }

        return view('admin.news-categories.form', ['category' => new NewsCategory()]);
    }

    public function store(Request $request)
    {
        if (!$this->hasTable()) {
            return redirect()
                ->route('admin.news-categories.index')
                ->with('error', 'Execute as migrations antes de gerenciar categorias.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:news_categories,name'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['name']);

        $category = NewsCategory::create($data);

        return redirect()
            ->route('admin.news-categories.edit', $category)
            ->with('success', 'Categoria criada com sucesso.');
    }

    public function edit(NewsCategory $news_category)
    {
        if (!$this->hasTable()) {
            return redirect()
                ->route('admin.news-categories.index')
                ->with('error', 'Execute as migrations antes de gerenciar categorias.');
        }

        return view('admin.news-categories.form', ['category' => $news_category]);
    }

    public function update(Request $request, NewsCategory $news_category)
    {
        if (!$this->hasTable()) {
            return redirect()
                ->route('admin.news-categories.index')
                ->with('error', 'Execute as migrations antes de gerenciar categorias.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:news_categories,name,' . $news_category->id],
        ]);

        if ($news_category->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $news_category->id);
        }

        $news_category->update($data);

        return back()->with('success', 'Categoria atualizada com sucesso.');
    }

    public function destroy(NewsCategory $news_category)
    {
        if (!$this->hasTable()) {
            return redirect()
                ->route('admin.news-categories.index')
                ->with('error', 'Execute as migrations antes de gerenciar categorias.');
        }

        $news_category->delete();

        return redirect()
            ->route('admin.news-categories.index')
            ->with('success', 'Categoria removida.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        $query = NewsCategory::query();
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function hasTable(): bool
    {
        static $cache = null;

        if ($cache !== null) {
            return $cache;
        }

        try {
            return $cache = Schema::hasTable('news_categories');
        } catch (\Throwable $e) {
            return $cache = false;
        }
    }
}
