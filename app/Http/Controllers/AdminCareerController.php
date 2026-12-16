<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\CareerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminCareerController extends Controller
{
    private array $departments = [
        'engineering' => 'Engineering',
        'sales' => 'Sales & Advisory',
        'legal' => 'Legal & RERA',
        'acquisition' => 'Land Acquisition',
    ];

    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $careers = Career::orderBy('sort_order')->orderByDesc('id')->get();
        $departments = $this->departments;
        foreach ($careers as $c) {
            if ($c->department && $c->department_label && ! isset($departments[$c->department])) {
                $departments[$c->department] = $c->department_label;
            }
        }

        return view('admin.careers', [
            'careers' => $careers,
            'departments' => $departments,
        ]);
    }

    public function applications(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $applications = CareerApplication::orderByDesc('id')->get();

        return view('admin.applications', [
            'applications' => $applications,
        ]);
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:100'],
            'custom_department' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'employment_type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:120'],
            'experience' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        [$dept, $deptLabel] = $this->resolveDepartment($data['department'], $data['custom_department'] ?? null);
        $keywords = strtolower($data['title'] . ' ' . $data['location'] . ' ' . $deptLabel);

        Career::create([
            'title' => trim($data['title']),
            'department' => $dept,
            'department_label' => $deptLabel,
            'description' => trim($data['description']),
            'employment_type' => trim($data['employment_type']),
            'location' => trim($data['location']),
            'experience' => trim($data['experience']),
            'search_keywords' => Str::limit($keywords, 240, ''),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.careers.index')->with('success', 'Job posting created successfully.');
    }

    public function update(Request $request, Career $career)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:100'],
            'custom_department' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'employment_type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:120'],
            'experience' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        [$dept, $deptLabel] = $this->resolveDepartment($data['department'], $data['custom_department'] ?? null);
        $keywords = strtolower($data['title'] . ' ' . $data['location'] . ' ' . $deptLabel);

        $career->update([
            'title' => trim($data['title']),
            'department' => $dept,
            'department_label' => $deptLabel,
            'description' => trim($data['description']),
            'employment_type' => trim($data['employment_type']),
            'location' => trim($data['location']),
            'experience' => trim($data['experience']),
            'search_keywords' => Str::limit($keywords, 240, ''),
            'is_active' => $request->has('is_active'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.careers.index')->with('success', 'Job posting updated successfully.');
    }

    public function destroy(Request $request, Career $career)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $career->delete();

        return redirect()->route('admin.careers.index')->with('success', 'Job posting deleted.');
    }

    public function updateApplicationStatus(Request $request, CareerApplication $application)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'status' => ['required', 'in:new,reviewed,shortlisted,rejected'],
        ]);

        $application->update(['status' => $data['status']]);

        return redirect()->route('admin.applications.index')->with('success', 'Application status updated.');
    }

    public function destroyApplication(Request $request, CareerApplication $application)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        if ($application->resume_path && str_starts_with($application->resume_path, 'assets/docs/resumes/')) {
            $full = public_path($application->resume_path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
        $application->delete();

        return redirect()->route('admin.applications.index')->with('success', 'Application deleted.');
    }

    private function resolveDepartment(string $selected, ?string $custom): array
    {
        if ($selected === '__custom__' && trim((string) $custom) !== '') {
            $label = trim((string) $custom);
            $slug = Str::slug($label) ?: 'other';
            return [$slug, $label];
        }

        if (isset($this->departments[$selected])) {
            return [$selected, $this->departments[$selected]];
        }

        $existing = Career::where('department', $selected)->value('department_label');
        $label = $existing ?: ucwords(str_replace(['-', '_'], ' ', $selected));

        return [Str::slug($selected) ?: 'general', $label];
    }
}
