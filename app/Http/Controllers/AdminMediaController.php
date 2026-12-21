<?php

namespace App\Http\Controllers;

use App\Models\PressClipping;
use Illuminate\Http\Request;

class AdminMediaController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $clippings = PressClipping::orderBy('media_type')->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.media', compact('clippings'));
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

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        PressClipping::create($this->validatedPayload($request));

        return redirect()->route('admin.media.index')->with('success', 'Media item added successfully.');
    }

    public function update(Request $request, PressClipping $clipping)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $clipping->update($this->validatedPayload($request, $clipping));

        return redirect()->route('admin.media.index')->with('success', 'Media item updated successfully.');
    }

    public function destroy(Request $request, PressClipping $clipping)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $clipping->delete();

        return redirect()->route('admin.media.index')->with('success', 'Media item deleted.');
    }

    private function validatedPayload(Request $request, ?PressClipping $existing = null): array
    {
        $type = $request->input('media_type') === 'video' ? 'video' : 'clipping';

        $data = $request->validate([
            'media_type' => ['required', 'in:clipping,video'],
            'title' => ['required', 'string', 'max:255'],
            'publication' => [$type === 'clipping' ? 'required' : 'nullable', 'string', 'max:120'],
            'published_date' => [$type === 'clipping' ? 'required' : 'nullable', 'string', 'max:60'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'video_path' => [$type === 'video' ? 'required' : 'nullable', 'string', 'max:255'],
            'btn_text' => ['nullable', 'string', 'max:120'],
            'btn_url' => ['nullable', 'string', 'max:255'],
        ]);

        $imagePath = trim((string) ($data['image_path'] ?? ''));
        if ($imagePath === '') {
            $imagePath = $type === 'clipping'
                ? ($existing?->image ?: 'assets/img/press-placeholder.svg')
                : null;
        }

        return [
            'media_type' => $type,
            'title' => trim($data['title']),
            'publication' => $type === 'clipping' ? trim((string) ($data['publication'] ?? '')) : null,
            'published_date' => $type === 'clipping' ? trim((string) ($data['published_date'] ?? '')) : null,
            'eyebrow' => $type === 'video' ? (trim((string) ($data['eyebrow'] ?? '')) ?: null) : null,
            'description' => $type === 'video' ? (trim((string) ($data['description'] ?? '')) ?: null) : null,
            'image' => $imagePath,
            'video_path' => $type === 'video' ? trim((string) ($data['video_path'] ?? '')) : null,
            'btn_text' => $type === 'video' ? (trim((string) ($data['btn_text'] ?? '')) ?: null) : null,
            'btn_url' => $type === 'video' ? (trim((string) ($data['btn_url'] ?? '')) ?: null) : null,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => 0,
        ];
    }
}
