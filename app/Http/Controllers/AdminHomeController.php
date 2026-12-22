<?php

namespace App\Http\Controllers;

use App\Models\HomeSetting;
use Illuminate\Http\Request;

class AdminHomeController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $home = HomeSetting::first() ?? new HomeSetting([
            'cap_active' => true,
            'app_active' => true,
            'metrics_active' => true,
            'process_active' => true,
            'walkthrough_active' => true,
        ]);

        return view('admin.home-sections', compact('home'));
    }

    public function update(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'cap_eyebrow' => ['nullable', 'string', 'max:120'],
            'cap_title' => ['nullable', 'string', 'max:255'],
            'cap_subtitle' => ['nullable', 'string'],
            'app_eyebrow' => ['nullable', 'string', 'max:120'],
            'app_title' => ['nullable', 'string', 'max:255'],
            'app_desc' => ['nullable', 'string'],
            'app_image' => ['nullable', 'string', 'max:255'],
            'app_play_url' => ['nullable', 'string', 'max:500'],
            'app_store_url' => ['nullable', 'string', 'max:500'],
            'metrics_eyebrow' => ['nullable', 'string', 'max:120'],
            'metrics_title' => ['nullable', 'string', 'max:255'],
            'metrics_trust_pill' => ['nullable', 'string', 'max:120'],
            'process_eyebrow' => ['nullable', 'string', 'max:120'],
            'process_title' => ['nullable', 'string', 'max:255'],
            'process_subtitle' => ['nullable', 'string'],
            'walkthrough_bg' => ['nullable', 'string', 'max:255'],
            'walkthrough_eyebrow' => ['nullable', 'string', 'max:120'],
            'walkthrough_title' => ['nullable', 'string', 'max:255'],
            'walkthrough_desc' => ['nullable', 'string'],
            'walkthrough_btn_text' => ['nullable', 'string', 'max:120'],
            'walkthrough_btn_url' => ['nullable', 'string', 'max:255'],
            'walkthrough_play_url' => ['nullable', 'string', 'max:255'],
            'rating_score' => ['nullable', 'string', 'max:20'],
            'rating_label' => ['nullable', 'string', 'max:120'],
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
                $hasText = false;
                foreach ($fields as $f) {
                    $val = trim((string) ($r[$f] ?? ''));
                    $item[$f] = $val;
                    if ($val !== '' && $f !== 'icon') {
                        $hasText = true;
                    }
                }
                if ($hasText) {
                    $out[] = $item;
                }
            }
            return $out;
        };

        $chipsRaw = $request->input('approval_chips', []);
        $chips = is_array($chipsRaw)
            ? array_values(array_filter(array_map(fn ($v) => trim((string) $v), $chipsRaw), fn ($v) => $v !== ''))
            : [];

        HomeSetting::updateOrCreate(['id' => 1], [
            'cap_active' => $request->boolean('cap_active'),
            'cap_eyebrow' => trim((string) ($data['cap_eyebrow'] ?? '')) ?: null,
            'cap_title' => trim((string) ($data['cap_title'] ?? '')) ?: null,
            'cap_subtitle' => trim((string) ($data['cap_subtitle'] ?? '')) ?: null,
            'capabilities' => $cleanRows('capabilities', ['icon', 'title', 'desc', 'tag', 'url']),
            'app_active' => $request->boolean('app_active'),
            'app_eyebrow' => trim((string) ($data['app_eyebrow'] ?? '')) ?: null,
            'app_title' => trim((string) ($data['app_title'] ?? '')) ?: null,
            'app_desc' => trim((string) ($data['app_desc'] ?? '')) ?: null,
            'app_image' => trim((string) ($data['app_image'] ?? '')) ?: 'assets/img/app-hand-mockup.webp',
            'app_play_url' => trim((string) ($data['app_play_url'] ?? '')) ?: null,
            'app_store_url' => trim((string) ($data['app_store_url'] ?? '')) ?: null,
            'metrics_active' => $request->boolean('metrics_active'),
            'metrics_eyebrow' => trim((string) ($data['metrics_eyebrow'] ?? '')) ?: null,
            'metrics_title' => trim((string) ($data['metrics_title'] ?? '')) ?: null,
            'metrics_trust_pill' => trim((string) ($data['metrics_trust_pill'] ?? '')) ?: null,
            'metrics' => $cleanRows('metrics', ['icon', 'tag', 'target', 'suffix', 'title', 'desc', 'bar_width']),
            'process_active' => $request->boolean('process_active'),
            'process_eyebrow' => trim((string) ($data['process_eyebrow'] ?? '')) ?: null,
            'process_title' => trim((string) ($data['process_title'] ?? '')) ?: null,
            'process_subtitle' => trim((string) ($data['process_subtitle'] ?? '')) ?: null,
            'process_steps' => $cleanRows('process_steps', ['title', 'desc']),
            'walkthrough_active' => $request->boolean('walkthrough_active'),
            'walkthrough_bg' => trim((string) ($data['walkthrough_bg'] ?? '')) ?: 'assets/img/hero-layout-2.jpg',
            'walkthrough_eyebrow' => trim((string) ($data['walkthrough_eyebrow'] ?? '')) ?: null,
            'walkthrough_title' => trim((string) ($data['walkthrough_title'] ?? '')) ?: null,
            'walkthrough_desc' => trim((string) ($data['walkthrough_desc'] ?? '')) ?: null,
            'walkthrough_btn_text' => trim((string) ($data['walkthrough_btn_text'] ?? '')) ?: null,
            'walkthrough_btn_url' => trim((string) ($data['walkthrough_btn_url'] ?? '')) ?: null,
            'walkthrough_play_url' => trim((string) ($data['walkthrough_play_url'] ?? '')) ?: null,
            'rating_score' => trim((string) ($data['rating_score'] ?? '')) ?: '4.90',
            'rating_label' => trim((string) ($data['rating_label'] ?? '')) ?: '1,480+ Verified Buyers',
            'approval_chips' => $chips,
        ]);

        return redirect()->route('admin.home.index')->with('success', 'Home page sections updated.');
    }
}
