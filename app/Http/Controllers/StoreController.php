<?php

namespace App\Http\Controllers;

use App\Models\StoreCategory;
use App\Models\StoreItem;
use App\Support\StoreCart;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StoreController extends Controller
{
    public function __construct(private readonly StoreCart $cart)
    {
    }

    public function index(Request $request)
    {
        if (!session()->has('player')) {
            return redirect()
                ->route('home')
                ->with('error', 'Você precisa estar logado para acessar a loja.');
        }

        $tablesReady = Schema::hasTable('shop_categories') && Schema::hasTable('global_items');

        $categories = collect();
        $items = collect();
        $activeCategory = null;

        $search = trim((string) $request->input('search'));
        $categorySlug = trim((string) $request->input('category'));
        $order = (string) $request->input('order', 'featured');

        if ($tablesReady) {
            $categories = StoreCategory::query()
                ->withTrashed()
                ->withCount(['items' => fn ($query) => $query->active()])
                ->orderBy('name')
                ->get();

            if ($categories->isEmpty()) {
                $categories = StoreCategory::query()
                    ->withTrashed()
                    ->withCount(['items' => fn ($query) => $query->active()])
                    ->orderBy('name')
                    ->get();

                if ($categories->isEmpty()) {
                    $categories = StoreItem::query()
                        ->active()
                        ->with(['category', 'legacyCategory'])
                        ->get()
                        ->groupBy(function (StoreItem $item) {
                            return $item->category?->id
                                ?? $item->legacyCategory?->id
                                ?? $item->category_id
                                ?? $item->itemable_id
                                ?? $item->id;
                        })
                        ->map(function ($items, $id) {
                            /** @var StoreItem $first */
                            $first = $items->first();
                            $name = $first->display_category_name
                                ?? 'Categoria ' . $id;

                            $category = new StoreCategory([
                                'name' => $name,
                            ]);
                            $category->id = $id;
                            $category->items_count = $items->count();

                            return $category;
                        })
                        ->values();
                }
            }

            $itemsQuery = StoreItem::query()
                ->with(['category'])
                ->active();

            if ($categorySlug !== '') {
                $activeCategory = $categories->first(fn (StoreCategory $category) => $category->slug === $categorySlug);

                if ($activeCategory) {
                    $itemsQuery->where('category_id', $activeCategory->id);
                }
            }

            if ($search !== '') {
                $itemsQuery->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', '%' . $search . '%')
                        ->orWhere('summary', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            match ($order) {
                'name_asc' => $itemsQuery->orderBy('name'),
                'name_desc' => $itemsQuery->orderByDesc('name'),
                'newest' => $itemsQuery->orderByDesc('created_at'),
                'oldest' => $itemsQuery->orderBy('created_at'),
                default => $itemsQuery->orderBy('name'),
            };

            $items = $itemsQuery->get();
        }

        $player = session('player');
        $walletTotal = 0;

        if (!empty($player['UserNum'])) {
            try {
                $cashConnection = config('donations.cash_connection', config('database.default'));
                $cashTable = config('donations.cash_table', 'CabalCash.dbo.CashAccount');
                $cashRow = DB::connection($cashConnection)
                    ->table(DB::raw($cashTable))
                    ->select('CashTotal')
                    ->where('UserNum', (int) $player['UserNum'])
                    ->first();

                if ($cashRow) {
                    $walletTotal = (int) ($cashRow->CashTotal ?? 0);
                }
            } catch (\Throwable $e) {
                $walletTotal = 0;
            }
        }

        $cartLines = $this->cart->toCollection();
        $cartTotal = $cartLines->sum('subtotal');

        return view('store.index', [
            'tableMissing' => !$tablesReady,
            'categories' => $categories,
            'items' => $items,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'order' => $order,
            'categorySlug' => $categorySlug,
            'cartLines' => $cartLines,
            'cartTotal' => $cartTotal,
            'walletTotal' => $walletTotal,
        ]);
    }
}
