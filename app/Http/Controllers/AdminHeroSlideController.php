<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use Illuminate\Http\Request;

class AdminHeroSlideController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $slides = HeroSlide::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.hero-slides', compact('slides'));
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'media_type' => ['required', 'in:video,image'],
            'media_path' => ['required', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:400'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        HeroSlide::create([
            'media_type' => $data['media_type'],
            'media_path' => trim($data['media_path']),
            'eyebrow' => trim((string) ($data['eyebrow'] ?? '')) ?: 'Residential Land Developer · Nagpur',
            'title' => trim($data['title']),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.hero.index')->with('success', 'Hero slide added successfully.');
    }

    public function update(Request $request, HeroSlide $slide)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'media_type' => ['required', 'in:video,image'],
            'media_path' => ['required', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:400'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slide->update([
            'media_type' => $data['media_type'],
            'media_path' => trim($data['media_path']),
            'eyebrow' => trim((string) ($data['eyebrow'] ?? '')) ?: 'Residential Land Developer · Nagpur',
            'title' => trim($data['title']),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.hero.index')->with('success', 'Hero slide updated successfully.');
    }

    public function destroy(Request $request, HeroSlide $slide)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $slide->delete();

        return redirect()->route('admin.hero.index')->with('success', 'Hero slide deleted.');
    }
}
