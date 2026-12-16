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

        return view('admin.dashboard');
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
