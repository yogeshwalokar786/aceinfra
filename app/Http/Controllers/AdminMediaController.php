<?php

namespace App\Http\Controllers;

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

        return view('admin.media', compact('clippings'));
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = trim((string) ($data['image_path'] ?? '')) ?: 'assets/img/press-placeholder.svg';
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
        }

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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = trim((string) ($data['image_path'] ?? '')) ?: $clipping->image;
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($clipping->image);
            $imagePath = $this->uploadImage($request->file('image'));
        }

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
