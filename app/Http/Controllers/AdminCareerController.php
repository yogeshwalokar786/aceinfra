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

        return view('admin.careers', [
            'careers' => $careers,
            'departments' => $this->departments,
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
            'department' => ['required', 'string', 'in:engineering,sales,legal,acquisition'],
            'description' => ['required', 'string'],
            'employment_type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:120'],
            'experience' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $dept = $data['department'];
        $keywords = strtolower($data['title'] . ' ' . $data['location'] . ' ' . $dept);

        Career::create([
            'title' => trim($data['title']),
            'department' => $dept,
            'department_label' => $this->departments[$dept] ?? ucfirst($dept),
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
            'department' => ['required', 'string', 'in:engineering,sales,legal,acquisition'],
            'description' => ['required', 'string'],
            'employment_type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:120'],
            'experience' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $dept = $data['department'];
        $keywords = strtolower($data['title'] . ' ' . $data['location'] . ' ' . $dept);

        $career->update([
            'title' => trim($data['title']),
            'department' => $dept,
            'department_label' => $this->departments[$dept] ?? ucfirst($dept),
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
}
