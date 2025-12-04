<?php

namespace App\Http\Controllers;

use App\Models\DonationPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminDonationPackageController extends Controller
{
    public function index()
    {
        $packages = DonationPackage::query()
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.donation-packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.donation-packages.form', [
            'package' => new DonationPackage(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'));
        }

        if (empty($data['slug'])) {
            $data['slug'] = DonationPackage::generateUniqueSlug($data['name']);
        }

        DonationPackage::create($data);

        return redirect()
            ->route('admin.donation-packages.index')
            ->with('success', 'Pacote criado com sucesso.');
    }

    public function edit(DonationPackage $donation_package)
    {
        return view('admin.donation-packages.form', [
            'package' => $donation_package,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, DonationPackage $donation_package)
    {
        $data = $this->validatedData($request, $donation_package->id);

        if ($request->hasFile('image')) {
            if ($donation_package->image_path && file_exists(public_path($donation_package->image_path))) {
                @unlink(public_path($donation_package->image_path));
            }
            $data['image_path'] = $this->storeImage($request->file('image'));
        }

        if (empty($data['slug'])) {
            if ($donation_package->name !== $data['name']) {
                $data['slug'] = DonationPackage::generateUniqueSlug($data['name']);
            } else {
                unset($data['slug']);
            }
        }

        $donation_package->update($data);

        return redirect()
            ->route('admin.donation-packages.index')
            ->with('success', 'Pacote atualizado com sucesso.');
    }

    public function destroy(DonationPackage $donation_package)
    {
        if ($donation_package->image_path && file_exists(public_path($donation_package->image_path))) {
            @unlink(public_path($donation_package->image_path));
        }

        $donation_package->delete();

        return redirect()
            ->route('admin.donation-packages.index')
            ->with('success', 'Pacote removido.');
    }

    private function validatedData(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160', 'regex:/^[a-z0-9\-]+$/', Rule::unique('donation_packages', 'slug')->ignore($id)],
            'highlight_label' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'items_count' => ['required', 'integer', 'min:1'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'ecoin' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'max:8'],
            'button_label' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        if (array_key_exists('image', $data)) {
            unset($data['image']);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        $data['slug'] = trim((string)($data['slug'] ?? ''));

        if (empty($data['sort_order'])) {
            $data['sort_order'] = 0;
        }

        if (empty($data['stock']) && $data['stock'] !== 0) {
            $data['stock'] = null;
        }

        if (isset($data['button_label'])) {
            $data['button_label'] = trim($data['button_label']) ?: null;
        }

        if (isset($data['highlight_label'])) {
            $data['highlight_label'] = trim($data['highlight_label']) ?: null;
        }

        return $data;
    }

    private function storeImage($file): string
    {
        $dir = public_path('uploads/donation-packages');
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $name = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return 'uploads/donation-packages/' . $name;
    }
}
