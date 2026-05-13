<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = \App\Models\LandingCarousel::orderBy('urutan', 'asc')->get();
        return view('admin.cms.carousel.index', compact('carousels'));
    }

    public function create()
    {
        return view('admin.cms.carousel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
        ]);

        $path = $request->file('image')->store('carousel', 'public');

        \App\Models\LandingCarousel::create([
            'image_path' => $path,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'urutan' => $request->urutan ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.cms.carousel.index')->with('success', 'Carousel berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $carousel = \App\Models\LandingCarousel::findOrFail($id);
        return view('admin.cms.carousel.edit', compact('carousel'));
    }

    public function update(Request $request, string $id)
    {
        $carousel = \App\Models\LandingCarousel::findOrFail($id);
        
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
        ]);

        $data = $request->only(['title', 'subtitle', 'button_text', 'button_link']);
        $data['urutan'] = $request->urutan ?? 0;
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if (\Storage::exists('public/' . $carousel->image_path)) {
                \Storage::delete('public/' . $carousel->image_path);
            }
            $data['image_path'] = $request->file('image')->store('carousel', 'public');
        }

        $carousel->update($data);

        return redirect()->route('admin.cms.carousel.index')->with('success', 'Carousel berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $carousel = \App\Models\LandingCarousel::findOrFail($id);
        if (\Storage::exists('public/' . $carousel->image_path)) {
            \Storage::delete('public/' . $carousel->image_path);
        }
        $carousel->delete();
        return redirect()->route('admin.cms.carousel.index')->with('success', 'Carousel berhasil dihapus');
    }
}
