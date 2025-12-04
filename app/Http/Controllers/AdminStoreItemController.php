<?php

namespace App\Http\Controllers;

use App\Models\StoreCategory;
use App\Models\StoreItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminStoreItemController extends Controller
{
    public function index(): View
    {
        $items = StoreItem::query()
            ->with(['category'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.store-items.index', compact('items'));
    }

    public function create(): View
    {
        $item = new StoreItem();
        $categories = StoreCategory::query()->orderBy('name')->get();

        return view('admin.store-items.form', compact('item', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePayload($request);

        StoreItem::create($data);

        return redirect()
            ->route('admin.store-items.index')
            ->with('success', 'Item cadastrado com sucesso.');
    }

    public function edit(StoreItem $storeItem): View
    {
        $categories = StoreCategory::query()->orderBy('name')->get();

        return view('admin.store-items.form', [
            'item' => $storeItem,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, StoreItem $storeItem): RedirectResponse
    {
        $data = $this->validatePayload($request, $storeItem);

        $storeItem->update($data);

        return redirect()
            ->route('admin.store-items.index')
            ->with('success', 'Item atualizado.');
    }

    public function destroy(StoreItem $storeItem): RedirectResponse
    {
        $storeItem->delete();

        return redirect()
            ->route('admin.store-items.index')
            ->with('success', 'Item removido.');
    }

    /**
     * @return array{id:int,name:string,category_id:?int,price:int,item_idx:?int,item_opt:?int,bound_idx:?int,duration_idx:?int,server_idx:int,max_per_order:?int,max_per_player:?int,image_path:?string,summary:?string,description:?string,is_active:bool,meta:array,force_slots:array}
     */
    private function validatePayload(Request $request, ?StoreItem $existing = null): array
    {
        $idRule = ['required', 'integer', 'min:1'];
        if ($existing !== null) {
            $idRule[] = 'unique:global_items,id,' . $existing->id;
        } else {
            $idRule[] = 'unique:global_items,id';
        }

        $validated = $request->validate([
            'id' => $idRule,
            'name' => ['required', 'string', 'max:180'],
            'category_id' => ['nullable', 'integer', 'exists:shop_categories,id'],
            'price' => ['required', 'integer', 'min:0'],
            'item_idx' => ['nullable', 'integer', 'min:0'],
            'item_opt' => ['nullable', 'integer', 'min:0'],
            'bound_idx' => ['nullable', 'integer', 'min:0'],
            'duration_idx' => ['nullable', 'integer', 'min:0'],
            'server_idx' => ['nullable', 'integer', 'min:1'],
            'max_per_order' => ['nullable', 'integer', 'min:1'],
            'max_per_player' => ['nullable', 'integer', 'min:1'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'force_slots' => ['nullable', 'string', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $slots = StoreItem::normalizeForceSlotsInput($request->input('force_slots', ''));

        $meta = $existing?->meta ?? [];
        unset($meta['force_slots']);

        $payload = [
            'id' => $validated['id'],
            'name' => $validated['name'],
            'category_id' => $validated['category_id'] ?? null,
            'price' => $validated['price'],
            'item_idx' => $validated['item_idx'] ?? null,
            'item_opt' => $validated['item_opt'] ?? null,
            'bound_idx' => $validated['bound_idx'] ?? null,
            'duration_idx' => $validated['duration_idx'] ?? null,
            'server_idx' => $validated['server_idx'] ?? config('store.default_server_idx', 1),
            'max_per_order' => $validated['max_per_order'] ?? null,
            'max_per_player' => $validated['max_per_player'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'meta' => $meta,
            'force_slots' => $slots,
        ];

        return $payload;
    }
}
