<?php

namespace App\Http\Controllers;

use App\Models\DirectorSetting;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class AdminTeamController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $members = TeamMember::orderBy('sort_order')->orderByDesc('id')->get();
        $director = DirectorSetting::current() ?? new DirectorSetting(['is_active' => true]);

        return view('admin.team', compact('members', 'director'));
    }

    public function updateDirector(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:255'],
            'quote' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
            'stat1_val' => ['nullable', 'string', 'max:60'],
            'stat1_label' => ['nullable', 'string', 'max:120'],
            'stat2_val' => ['nullable', 'string', 'max:60'],
            'stat2_label' => ['nullable', 'string', 'max:120'],
            'stat3_val' => ['nullable', 'string', 'max:60'],
            'stat3_label' => ['nullable', 'string', 'max:120'],
        ]);

        DirectorSetting::updateOrCreate(['id' => 1], [
            'is_active' => $request->boolean('is_active'),
            'name' => trim($data['name']),
            'role' => trim($data['role']),
            'education' => trim((string) ($data['education'] ?? '')) ?: null,
            'photo' => trim((string) ($data['photo'] ?? '')) ?: 'assets/img/director-placeholder.svg',
            'eyebrow' => trim((string) ($data['eyebrow'] ?? '')) ?: null,
            'title' => trim((string) ($data['title'] ?? '')) ?: null,
            'quote' => trim((string) ($data['quote'] ?? '')) ?: null,
            'note' => trim((string) ($data['note'] ?? '')) ?: null,
            'stat1_val' => trim((string) ($data['stat1_val'] ?? '')) ?: null,
            'stat1_label' => trim((string) ($data['stat1_label'] ?? '')) ?: null,
            'stat2_val' => trim((string) ($data['stat2_val'] ?? '')) ?: null,
            'stat2_label' => trim((string) ($data['stat2_label'] ?? '')) ?: null,
            'stat3_val' => trim((string) ($data['stat3_val'] ?? '')) ?: null,
            'stat3_label' => trim((string) ($data['stat3_label'] ?? '')) ?: null,
        ]);

        return redirect()->route('admin.team.index')->with('success', "Director's Desk section updated.");
    }

    public function create(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.team-form', ['member' => null]);
    }

    public function edit(Request $request, TeamMember $member)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.team-form', compact('member'));
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        TeamMember::create($this->validatedPayload($request));

        return redirect()->route('admin.team.index')->with('success', 'Team member added successfully.');
    }

    public function update(Request $request, TeamMember $member)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $member->update($this->validatedPayload($request));

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(Request $request, TeamMember $member)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $member->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }

    private function validatedPayload(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'string', 'max:255'],
        ]);

        return [
            'name' => trim($data['name']),
            'role' => trim($data['role']),
            'education' => trim((string) ($data['education'] ?? '')) ?: null,
            'bio' => trim((string) ($data['bio'] ?? '')),
            'photo' => trim((string) ($data['photo'] ?? '')) ?: 'assets/img/director-placeholder.svg',
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => 0,
        ];
    }
}
