<?php

namespace App\Http\Controllers;

use App\Models\StoreCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminStoreCategoryController extends Controller
{
    public function index(): View
    {
        $categories = StoreCategory::query()
            ->withTrashed()
            ->orderByDesc('created_at')
            ->paginate(18);

        return view('admin.store-categories.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new StoreCategory();

        return view('admin.store-categories.form', compact('category'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        StoreCategory::create($data);

        return redirect()
            ->route('admin.store-categories.index')
            ->with('success', 'Categoria criada com sucesso.');
    }

    public function edit(StoreCategory $storeCategory): View
    {
        return view('admin.store-categories.form', [
            'category' => $storeCategory,
        ]);
    }

    public function update(Request $request, StoreCategory $storeCategory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $storeCategory->update($data);

        return redirect()
            ->route('admin.store-categories.index')
            ->with('success', 'Categoria atualizada.');
    }

    public function destroy(StoreCategory $storeCategory): RedirectResponse
    {
        $storeCategory->delete();

        return redirect()
            ->route('admin.store-categories.index')
            ->with('success', 'Categoria removida.');
    }
}
