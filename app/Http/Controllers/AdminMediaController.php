<?php

namespace App\Http\Controllers;

use App\Models\MediaFeatured;
use App\Models\PressClipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminMediaController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $clippings = PressClipping::orderBy('sort_order')->orderByDesc('id')->get();
        $featured = MediaFeatured::first();

        return view('admin.media', compact('clippings', 'featured'));
    }

    public function create(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.media-form', ['clipping' => null]);
    }

    public function edit(Request $request, PressClipping $clipping)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.media-form', compact('clipping'));
    }

    public function updateFeatured(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'video_path' => ['nullable', 'string', 'max:255'],
            'poster_path' => ['nullable', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'btn_text' => ['nullable', 'string', 'max:120'],
            'btn_url' => ['nullable', 'string', 'max:255'],
        ]);

        MediaFeatured::updateOrCreate(['id' => 1], [
            'is_active' => $request->boolean('is_active'),
            'video_path' => trim((string) ($data['video_path'] ?? '')) ?: null,
            'poster_path' => trim((string) ($data['poster_path'] ?? '')) ?: null,
            'eyebrow' => trim((string) ($data['eyebrow'] ?? '')) ?: null,
            'title' => trim((string) ($data['title'] ?? '')) ?: null,
            'description' => trim((string) ($data['description'] ?? '')) ?: null,
            'btn_text' => trim((string) ($data['btn_text'] ?? '')) ?: null,
            'btn_url' => trim((string) ($data['btn_url'] ?? '')) ?: null,
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Featured drone video section updated.');
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'publication' => ['required', 'string', 'max:120'],
            'published_date' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = trim((string) ($data['image_path'] ?? '')) ?: 'assets/img/press-placeholder.svg';

        PressClipping::create([
            'publication' => trim($data['publication']),
            'published_date' => trim($data['published_date']),
            'title' => trim($data['title']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Press clipping added successfully.');
    }

    public function update(Request $request, PressClipping $clipping)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'publication' => ['required', 'string', 'max:120'],
            'published_date' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = trim((string) ($data['image_path'] ?? '')) ?: $clipping->image;

        $clipping->update([
            'publication' => trim($data['publication']),
            'published_date' => trim($data['published_date']),
            'title' => trim($data['title']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Press clipping updated successfully.');
    }

    public function destroy(Request $request, PressClipping $clipping)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $this->deleteUploadedImage($clipping->image);
        $clipping->delete();

        return redirect()->route('admin.media.index')->with('success', 'Press clipping deleted.');
    }

    private function uploadImage($file): string
    {
        $dir = public_path('assets/img/press');
        File::ensureDirectoryExists($dir);
        $name = 'press-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return 'assets/img/press/' . $name;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || str_contains($path, 'press-placeholder.svg')) {
            return;
        }
        if (str_starts_with($path, 'assets/img/press/')) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
