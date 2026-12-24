<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = DB::table('admins')
            ->where('email', strtolower(trim($credentials['email'])))
            ->where('is_active', 1)
            ->first();

        if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email address or password.']);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_email' => $admin->email,
            'admin_role' => $admin->role,
        ]);

        DB::table('admins')
            ->where('id', $admin->id)
            ->update(['last_login_at' => now(), 'updated_at' => now()]);

        return redirect()->route('admin.dashboard');
    }

    public function dashboard(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $safeCount = function (callable $fn, int $default = 0): int {
            try {
                return (int) $fn();
            } catch (\Throwable $e) {
                return $default;
            }
        };

        $safeList = function (callable $fn) {
            try {
                return $fn();
            } catch (\Throwable $e) {
                return collect();
            }
        };

        $stats = [
            'projects_total' => $safeCount(fn () => \App\Models\Project::count()),
            'projects_ongoing' => $safeCount(fn () => \App\Models\Project::where('status', 'like', '%ongoing%')->orWhere('status', 'like', '%current%')->count()),
            'careers_total' => $safeCount(fn () => \App\Models\Career::count()),
            'careers_active' => $safeCount(fn () => \App\Models\Career::where('is_active', 1)->count()),
            'applications_total' => $safeCount(fn () => \App\Models\CareerApplication::count()),
            'applications_new' => $safeCount(fn () => \App\Models\CareerApplication::whereIn('status', ['new', 'pending', 'New'])->count()),
            'media_total' => $safeCount(fn () => \App\Models\PressClipping::count()),
            'team_total' => $safeCount(fn () => \App\Models\TeamMember::count()),
            'hero_active' => $safeCount(fn () => \App\Models\HeroSlide::where('is_active', 1)->count()),
            'testimonials_total' => $safeCount(fn () => \App\Models\Testimonial::where('is_active', 1)->count()),
            'brands_total' => $safeCount(fn () => \App\Models\BrandLogo::where('is_active', 1)->count()),
            'policies_total' => $safeCount(fn () => \App\Models\PolicyPage::count()),
        ];

        $recentProjects = $safeList(fn () => \App\Models\Project::orderByDesc('updated_at')->limit(5)->get(['id', 'slug', 'name', 'category', 'status', 'location', 'updated_at']));
        $recentApplications = $safeList(fn () => \App\Models\CareerApplication::orderByDesc('created_at')->limit(5)->get(['id', 'full_name', 'role_title', 'phone', 'email', 'status', 'created_at']));

        $trackingEnabled = false;
        try {
            $trackingEnabled = (bool) (\App\Models\TrackingSetting::first()?->master_enabled ?? false);
        } catch (\Throwable $e) {
            $trackingEnabled = false;
        }

        return view('admin.dashboard', compact('stats', 'recentProjects', 'recentApplications', 'trackingEnabled'));
    }

    public function profile(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $admin = DB::table('admins')->where('id', $request->session()->get('admin_id'))->first();
        if (! $admin) {
            return redirect()->route('admin.login');
        }

        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $adminId = $request->session()->get('admin_id');
        if (! $adminId) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
        ]);

        $email = strtolower(trim($data['email']));
        $exists = DB::table('admins')->where('email', $email)->where('id', '!=', $adminId)->exists();
        if ($exists) {
            return back()->withErrors(['email' => 'This email is already used by another admin.'])->withInput();
        }

        DB::table('admins')->where('id', $adminId)->update([
            'name' => trim($data['name']),
            'email' => $email,
            'updated_at' => now(),
        ]);

        $request->session()->put([
            'admin_name' => trim($data['name']),
            'admin_email' => $email,
        ]);

        return back()->with('success_profile', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $adminId = $request->session()->get('admin_id');
        if (! $adminId) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $admin = DB::table('admins')->where('id', $adminId)->first();
        if (! $admin || ! Hash::check($data['current_password'], $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        DB::table('admins')->where('id', $adminId)->update([
            'password' => Hash::make($data['password']),
            'updated_at' => now(),
        ]);

        return back()->with('success_password', 'Password changed successfully.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_name', 'admin_email', 'admin_role']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
