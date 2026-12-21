<?php

namespace App\Http\Controllers;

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

        return view('admin.team', compact('members'));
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
