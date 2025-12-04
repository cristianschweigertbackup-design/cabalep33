<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $activeCategory = $request->query('categoria');

        $supportsCategory = Schema::hasColumn('news', 'category') && Schema::hasTable('news_categories');

        $query = News::query()->where('status', 'published');

        if ($supportsCategory && $activeCategory) {
            $query->where('category', $activeCategory);
        } else {
            $activeCategory = null;
        }

        $news = $query
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        $categories = $supportsCategory
            ? NewsCategory::query()
                ->orderBy('name')
                ->get()
            : collect();

        return view('news.index', [
            'news' => $news,
            'categories' => $categories instanceof Collection ? $categories : collect($categories),
            'activeCategory' => $activeCategory,
            'supportsCategory' => $supportsCategory,
        ]);
    }

    public function show(string $slug)
    {
        $post = News::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('news.show', compact('post'));
    }
}
