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

    public function create(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.project-form', ['project' => null]);
    }

    public function edit(Request $request, Project $project)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.project-form', compact('project'));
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
            'status' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:120'],
            'acres' => ['nullable', 'string', 'max:120'],
            'sizes' => ['nullable', 'string', 'max:120'],
            'approval' => ['nullable', 'string', 'max:255'],
            'rera' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'logo_image' => ['nullable', 'string', 'max:255'],
            'brochure_path' => ['nullable', 'string', 'max:255'],
            'approved_banks' => ['nullable', 'string', 'max:255'],
            'map_lat' => ['nullable', 'string', 'max:40'],
            'map_lng' => ['nullable', 'string', 'max:40'],
            'zoning_map_image' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'meta_robots' => ['nullable', 'string', 'max:80'],
            'canonical_url' => ['nullable', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'schema_json' => ['nullable', 'string'],
            'overview' => ['nullable', 'string'],
        ]);

        $cleanRows = function (string $key, array $fields) use ($request): array {
            $rows = $request->input($key, []);
            if (! is_array($rows)) {
                return [];
            }
            $out = [];
            foreach ($rows as $r) {
                if (! is_array($r)) {
                    continue;
                }
                $item = [];
                $hasContent = false;
                foreach ($fields as $f) {
                    $val = trim((string) ($r[$f] ?? ''));
                    $item[$f] = $val;
                    if ($val !== '' && $f !== 'icon' && $f !== 'status') {
                        $hasContent = true;
                    }
                }
                if ($hasContent) {
                    $out[] = $item;
                }
            }
            return $out;
        };

        return [
            'name' => trim($data['name']),
            'category' => $data['category'],
            'status' => trim((string) ($data['status'] ?? '')),
            'location' => trim((string) ($data['location'] ?? '')),
            'price' => trim((string) ($data['price'] ?? '')),
            'acres' => trim((string) ($data['acres'] ?? '')),
            'sizes' => trim((string) ($data['sizes'] ?? '')),
            'approval' => trim((string) ($data['approval'] ?? '')),
            'rera' => trim((string) ($data['rera'] ?? '')),
            'image' => trim((string) ($data['image'] ?? '')),
            'logo_image' => trim((string) ($data['logo_image'] ?? '')) ?: null,
            'brochure_path' => trim((string) ($data['brochure_path'] ?? '')) ?: null,
            'approved_banks' => trim((string) ($data['approved_banks'] ?? '')) ?: null,
            'map_lat' => trim((string) ($data['map_lat'] ?? '')) ?: null,
            'map_lng' => trim((string) ($data['map_lng'] ?? '')) ?: null,
            'zoning_map_image' => trim((string) ($data['zoning_map_image'] ?? '')) ?: null,
            'plot_configs' => $cleanRows('plot_configs', ['dimension', 'area', 'facing', 'status']),
            'amenities' => $cleanRows('amenities', ['icon', 'title', 'sub']),
            'growth_drivers' => $cleanRows('growth_drivers', ['icon', 'title', 'sub']),
            'connectivity' => $cleanRows('connectivity', ['icon', 'time', 'title', 'desc']),
            'gallery_images' => $cleanRows('gallery_images', ['image', 'caption']),
            'meta_title' => trim((string) ($data['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($data['meta_description'] ?? '')) ?: null,
            'meta_keywords' => trim((string) ($data['meta_keywords'] ?? '')) ?: null,
            'meta_robots' => trim((string) ($data['meta_robots'] ?? '')) ?: 'index, follow',
            'canonical_url' => trim((string) ($data['canonical_url'] ?? '')) ?: null,
            'og_title' => trim((string) ($data['og_title'] ?? '')) ?: null,
            'og_description' => trim((string) ($data['og_description'] ?? '')) ?: null,
            'og_image' => trim((string) ($data['og_image'] ?? '')) ?: null,
            'schema_json' => trim((string) ($data['schema_json'] ?? '')) ?: null,
            'overview' => trim((string) ($data['overview'] ?? '')),
            'sort_order' => 0,
        ];
    }
}
