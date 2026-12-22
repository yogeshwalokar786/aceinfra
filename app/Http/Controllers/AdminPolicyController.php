<?php

namespace App\Http\Controllers;

use App\Models\PolicyPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPolicyController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $policies = PolicyPage::orderBy('id')->get();

        return view('admin.policies', compact('policies'));
    }

    public function create(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.policy-form', ['policy' => null]);
    }

    public function edit(Request $request, PolicyPage $policy)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.policy-form', compact('policy'));
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $payload = $this->validatedPayload($request);
        $baseSlug = Str::slug($payload['slug'] ?: $payload['title']) ?: 'policy';
        $slug = $baseSlug;
        $i = 2;
        while (PolicyPage::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $payload['slug'] = $slug;

        PolicyPage::create($payload);

        return redirect()->route('admin.policies.index')->with('success', 'Policy page created successfully.');
    }

    public function update(Request $request, PolicyPage $policy)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $payload = $this->validatedPayload($request);
        $baseSlug = Str::slug($payload['slug'] ?: $payload['title']) ?: $policy->slug;
        $slug = $baseSlug;
        $i = 2;
        while (PolicyPage::where('slug', $slug)->where('id', '!=', $policy->id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $payload['slug'] = $slug;

        $policy->update($payload);

        return redirect()->route('admin.policies.index')->with('success', 'Policy page updated successfully.');
    }

    public function destroy(Request $request, PolicyPage $policy)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $policy->delete();

        return redirect()->route('admin.policies.index')->with('success', 'Policy page deleted.');
    }

    private function validatedPayload(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'effective_date' => ['nullable', 'string', 'max:80'],
            'content' => ['required', 'string'],
        ]);

        return [
            'title' => trim($data['title']),
            'slug' => trim((string) ($data['slug'] ?? '')),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')) ?: null,
            'effective_date' => trim((string) ($data['effective_date'] ?? '')) ?: null,
            'content' => trim($data['content']),
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
