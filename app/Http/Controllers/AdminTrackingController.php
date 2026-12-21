<?php

namespace App\Http\Controllers;

use App\Models\TrackingSetting;
use Illuminate\Http\Request;

class AdminTrackingController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $tracking = TrackingSetting::first() ?? new TrackingSetting(['is_enabled' => true]);

        return view('admin.tracking', compact('tracking'));
    }

    public function update(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'gtm_id' => ['nullable', 'string', 'max:80'],
            'ga4_id' => ['nullable', 'string', 'max:80'],
            'ads_id' => ['nullable', 'string', 'max:80'],
            'clarity_id' => ['nullable', 'string', 'max:80'],
            'fb_id' => ['nullable', 'string', 'max:80'],
            'gsc_code' => ['nullable', 'string', 'max:255'],
            'bing_code' => ['nullable', 'string', 'max:255'],
            'fb_domain_code' => ['nullable', 'string', 'max:255'],
            'head_scripts' => ['nullable', 'string'],
            'body_top_scripts' => ['nullable', 'string'],
            'body_end_scripts' => ['nullable', 'string'],
        ]);

        TrackingSetting::updateOrCreate(['id' => 1], [
            'is_enabled' => $request->boolean('is_enabled'),
            'gtm_active' => $request->boolean('gtm_active'),
            'gtm_id' => trim((string) ($data['gtm_id'] ?? '')) ?: null,
            'ga4_active' => $request->boolean('ga4_active'),
            'ga4_id' => trim((string) ($data['ga4_id'] ?? '')) ?: null,
            'ads_active' => $request->boolean('ads_active'),
            'ads_id' => trim((string) ($data['ads_id'] ?? '')) ?: null,
            'clarity_active' => $request->boolean('clarity_active'),
            'clarity_id' => trim((string) ($data['clarity_id'] ?? '')) ?: null,
            'fb_active' => $request->boolean('fb_active'),
            'fb_id' => trim((string) ($data['fb_id'] ?? '')) ?: null,
            'gsc_active' => $request->boolean('gsc_active'),
            'gsc_code' => trim((string) ($data['gsc_code'] ?? '')) ?: null,
            'bing_active' => $request->boolean('bing_active'),
            'bing_code' => trim((string) ($data['bing_code'] ?? '')) ?: null,
            'fb_domain_active' => $request->boolean('fb_domain_active'),
            'fb_domain_code' => trim((string) ($data['fb_domain_code'] ?? '')) ?: null,
            'head_active' => $request->boolean('head_active'),
            'head_scripts' => trim((string) ($data['head_scripts'] ?? '')) ?: null,
            'body_top_active' => $request->boolean('body_top_active'),
            'body_top_scripts' => trim((string) ($data['body_top_scripts'] ?? '')) ?: null,
            'body_end_active' => $request->boolean('body_end_active'),
            'body_end_scripts' => trim((string) ($data['body_end_scripts'] ?? '')) ?: null,
        ]);

        return redirect()->route('admin.tracking.index')->with('success', 'Analytics, tags & pixel settings saved.');
    }
}
