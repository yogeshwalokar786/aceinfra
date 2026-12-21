<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class AdminTestimonialController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $testimonials = Testimonial::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.testimonials', compact('testimonials'));
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        Testimonial::create($this->validatedPayload($request));

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully.');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $testimonial->update($this->validatedPayload($request));

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Request $request, Testimonial $testimonial)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    private function validatedPayload(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'project_name' => ['required', 'string', 'max:120'],
            'initials' => ['nullable', 'string', 'max:4'],
            'quote' => ['required', 'string', 'max:1000'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $name = trim($data['name']);
        $initials = trim((string) ($data['initials'] ?? ''));
        if ($initials === '') {
            $parts = preg_split('/\s+/', $name) ?: [];
            $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
        }

        return [
            'name' => $name,
            'role' => trim($data['role']),
            'project_name' => trim($data['project_name']),
            'initials' => strtoupper($initials),
            'quote' => trim($data['quote']),
            'rating' => (int) ($data['rating'] ?? 5),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }
}
