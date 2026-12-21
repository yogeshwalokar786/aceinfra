<?php

namespace App\Http\Controllers;

use App\Models\BrandLogo;
use Illuminate\Http\Request;

class AdminBrandLogoController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $brands = BrandLogo::orderByDesc('id')->get();

        return view('admin.brands', compact('brands'));
    }

    public function store(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'image' => ['required', 'string', 'max:255'],
        ]);

        BrandLogo::create([
            'name' => trim($data['name']),
            'image' => trim($data['image']),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Brand logo added successfully.');
    }

    public function update(Request $request, BrandLogo $brand)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'image' => ['required', 'string', 'max:255'],
        ]);

        $brand->update([
            'name' => trim($data['name']),
            'image' => trim($data['image']),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Brand logo updated successfully.');
    }

    public function destroy(Request $request, BrandLogo $brand)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Brand logo deleted.');
    }
}
