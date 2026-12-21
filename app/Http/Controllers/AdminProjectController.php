<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProjectController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $projects = Project::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.projects', compact('projects'));
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $payload = $this->validatedPayload($request);
        $baseSlug = Str::slug($payload['name']) ?: 'project';
        $slug = $baseSlug;
        $i = 2;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $payload['slug'] = $slug;

        Project::create($payload);

        return redirect()->route('admin.projects.index')->with('success', 'Project added successfully.');
    }

    public function update(Request $request, Project $project)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $project->update($this->validatedPayload($request));

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Request $request, Project $project)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function validatedPayload(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:ready,ongoing,upcoming'],
            'status' => ['required', 'string', 'max:120'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'string', 'max:120'],
            'acres' => ['required', 'string', 'max:120'],
            'sizes' => ['required', 'string', 'max:120'],
            'approval' => ['required', 'string', 'max:255'],
            'rera' => ['required', 'string', 'max:255'],
            'image' => ['required', 'string', 'max:255'],
            'overview' => ['required', 'string'],
        ]);

        return [
            'name' => trim($data['name']),
            'category' => $data['category'],
            'status' => trim($data['status']),
            'location' => trim($data['location']),
            'price' => trim($data['price']),
            'acres' => trim($data['acres']),
            'sizes' => trim($data['sizes']),
            'approval' => trim($data['approval']),
            'rera' => trim($data['rera']),
            'image' => trim($data['image']),
            'overview' => trim($data['overview']),
            'sort_order' => 0,
        ];
    }
}
