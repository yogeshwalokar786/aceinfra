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

        HeroSlide::create($this->validatedPayload($request, true));

        return redirect()->route('admin.hero.index')->with('success', 'Hero slide added successfully.');
    }

    public function update(Request $request, HeroSlide $slide)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $slide->update($this->validatedPayload($request, false));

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

    private function validatedPayload(Request $request, bool $isCreate): array
    {
        $data = $request->validate([
            'media_type' => ['required', 'in:video,image'],
            'media_path' => ['required', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:400'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'btn1_text' => ['nullable', 'string', 'max:80'],
            'btn1_url' => ['nullable', 'string', 'max:255'],
            'btn2_text' => ['nullable', 'string', 'max:80'],
            'btn2_url' => ['nullable', 'string', 'max:255'],
            'stat1_val' => ['nullable', 'string', 'max:40'],
            'stat1_label' => ['nullable', 'string', 'max:80'],
            'stat2_val' => ['nullable', 'string', 'max:40'],
            'stat2_label' => ['nullable', 'string', 'max:80'],
            'stat3_val' => ['nullable', 'string', 'max:40'],
            'stat3_label' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $clean = fn (string $k) => trim((string) ($data[$k] ?? '')) ?: null;

        return [
            'media_type' => $data['media_type'],
            'media_path' => trim($data['media_path']),
            'eyebrow' => $clean('eyebrow'),
            'title' => $clean('title'),
            'subtitle' => $clean('subtitle'),
            'btn1_text' => $clean('btn1_text'),
            'btn1_url' => $clean('btn1_url'),
            'btn2_text' => $clean('btn2_text'),
            'btn2_url' => $clean('btn2_url'),
            'stat1_val' => $clean('stat1_val'),
            'stat1_label' => $clean('stat1_label'),
            'stat2_val' => $clean('stat2_val'),
            'stat2_label' => $clean('stat2_label'),
            'stat3_val' => $clean('stat3_val'),
            'stat3_label' => $clean('stat3_label'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ];
    }
}
