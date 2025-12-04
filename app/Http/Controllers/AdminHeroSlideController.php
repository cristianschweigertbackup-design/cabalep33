<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use Illuminate\Http\Request;

class AdminHeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::query()->orderByDesc('is_active')->orderByDesc('sort_order')->orderByDesc('created_at')->paginate(20);
        return view('admin.slider.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slider.form', ['slide' => new HeroSlide()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable','string','max:255'],
            'image' => ['required','image','max:5120'],
            'is_active' => ['sometimes','boolean'],
            'sort_order' => ['nullable','integer'],
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $data['image'] = $this->storeImage($request);

        $slide = HeroSlide::create($data);
        return redirect()->route('admin.slides.edit', $slide->id)->with('success', 'Slide criado.');
    }

    public function edit(HeroSlide $slide)
    {
        return view('admin.slider.form', compact('slide'));
    }

    public function update(Request $request, HeroSlide $slide)
    {
        $data = $request->validate([
            'title' => ['nullable','string','max:255'],
            'image' => ['nullable','image','max:5120'],
            'is_active' => ['sometimes','boolean'],
            'sort_order' => ['nullable','integer'],
        ]);
        if ($request->hasFile('image')) {
            $this->deleteFile($slide->image);
            $data['image'] = $this->storeImage($request);
        }
        $data['is_active'] = (bool) ($data['is_active'] ?? $slide->is_active);
        $data['sort_order'] = $data['sort_order'] ?? ($slide->sort_order ?? 0);

        $slide->update($data);
        return back()->with('success', 'Slide atualizado.');
    }

    public function destroy(HeroSlide $slide)
    {
        $this->deleteFile($slide->image);
        $slide->delete();
        return redirect()->route('admin.slides.index')->with('success', 'Slide excluído.');
    }

    public function toggle(HeroSlide $slide)
    {
        $slide->is_active = ! $slide->is_active;
        $slide->save();
        return back()->with('success', 'Slide '.($slide->is_active ? 'ativado' : 'desativado').'.');
    }

    private function storeImage(Request $request): string
    {
        $dir = public_path('uploads/hero');
        if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension());
        $name = 'hero-'.now()->format('YmdHis').'-'.bin2hex(random_bytes(3)).'.'.$ext;
        $file->move($dir, $name);
        return 'uploads/hero/'.$name;
    }

    private function deleteFile(?string $path): void
    {
        if (!$path) return;
        $full = public_path($path);
        if (is_file($full)) @unlink($full);
    }
}
