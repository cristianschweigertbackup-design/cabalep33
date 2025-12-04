<?php

namespace App\Http\Controllers;

use App\Models\DonationPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->has('player')) {
            return redirect()
                ->route('home')
                ->with('error', 'Faca login para acessar os pacotes de doacao.')
                ->with('showLoginModal', true);
        }

        $search = trim((string)$request->input('search'));
        $order = $request->input('order', 'price_asc');

        $tableExists = Schema::hasTable('donation_packages');

        $packages = collect();

        if ($tableExists) {
            $query = DonationPackage::query()
                ->active()
                ->orderBy('sort_order')
                ->orderByDesc('is_featured');

            if ($search !== '') {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            match ($order) {
                'price_desc' => $query->orderByDesc('price'),
                'name_asc' => $query->orderBy('name'),
                'name_desc' => $query->orderByDesc('name'),
                default => $query->orderBy('price'),
            };

            $packages = $query->get();
        }

        return view('donations.index', [
            'packages' => $packages,
            'search' => $search,
            'order' => $order,
            'tableMissing' => !$tableExists,
        ]);
    }
}
