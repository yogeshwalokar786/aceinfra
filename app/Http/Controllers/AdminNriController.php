<?php

namespace App\Http\Controllers;

use App\Models\NriSetting;
use Illuminate\Http\Request;

class AdminNriController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $nri = NriSetting::first() ?? new NriSetting();

        return view('admin.nri', compact('nri'));
    }

    public function update(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'adv_eyebrow' => ['nullable', 'string', 'max:120'],
            'adv_title' => ['nullable', 'string', 'max:255'],
            'adv_subtitle' => ['nullable', 'string'],
            'steps_eyebrow' => ['nullable', 'string', 'max:120'],
            'steps_title' => ['nullable', 'string', 'max:255'],
            'steps_subtitle' => ['nullable', 'string'],
            'online_eyebrow' => ['nullable', 'string', 'max:120'],
            'online_title' => ['nullable', 'string', 'max:255'],
            'online_subtitle' => ['nullable', 'string'],
            'online_box_eyebrow' => ['nullable', 'string', 'max:120'],
            'online_box_desc' => ['nullable', 'string'],
            'online_badge1' => ['nullable', 'string', 'max:120'],
            'online_badge2' => ['nullable', 'string', 'max:120'],
            'online_btn_text' => ['nullable', 'string', 'max:120'],
            'docs_eyebrow' => ['nullable', 'string', 'max:120'],
            'docs_title' => ['nullable', 'string', 'max:255'],
            'cta_eyebrow' => ['nullable', 'string', 'max:120'],
            'cta_title' => ['nullable', 'string', 'max:255'],
            'cta_desc' => ['nullable', 'string'],
            'cta_wa_text' => ['nullable', 'string', 'max:120'],
            'cta_phone_text' => ['nullable', 'string', 'max:120'],
            'cta_email_text' => ['nullable', 'string', 'max:120'],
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

        NriSetting::updateOrCreate(['id' => 1], [
            'adv_eyebrow' => trim((string) ($data['adv_eyebrow'] ?? '')) ?: null,
            'adv_title' => trim((string) ($data['adv_title'] ?? '')) ?: null,
            'adv_subtitle' => trim((string) ($data['adv_subtitle'] ?? '')) ?: null,
            'advantages' => $cleanRows('advantages', ['icon', 'title', 'desc']),
            'steps_eyebrow' => trim((string) ($data['steps_eyebrow'] ?? '')) ?: null,
            'steps_title' => trim((string) ($data['steps_title'] ?? '')) ?: null,
            'steps_subtitle' => trim((string) ($data['steps_subtitle'] ?? '')) ?: null,
            'steps' => $cleanRows('steps', ['tag', 'title', 'desc']),
            'online_eyebrow' => trim((string) ($data['online_eyebrow'] ?? '')) ?: null,
            'online_title' => trim((string) ($data['online_title'] ?? '')) ?: null,
            'online_subtitle' => trim((string) ($data['online_subtitle'] ?? '')) ?: null,
            'online_box_eyebrow' => trim((string) ($data['online_box_eyebrow'] ?? '')) ?: null,
            'online_box_desc' => trim((string) ($data['online_box_desc'] ?? '')) ?: null,
            'online_badge1' => trim((string) ($data['online_badge1'] ?? '')) ?: null,
            'online_badge2' => trim((string) ($data['online_badge2'] ?? '')) ?: null,
            'online_btn_text' => trim((string) ($data['online_btn_text'] ?? '')) ?: null,
            'online_steps' => $cleanRows('online_steps', ['icon', 'step_label', 'title', 'desc']),
            'docs_eyebrow' => trim((string) ($data['docs_eyebrow'] ?? '')) ?: null,
            'docs_title' => trim((string) ($data['docs_title'] ?? '')) ?: null,
            'checklist' => $cleanRows('checklist', ['label', 'text']),
            'cta_eyebrow' => trim((string) ($data['cta_eyebrow'] ?? '')) ?: null,
            'cta_title' => trim((string) ($data['cta_title'] ?? '')) ?: null,
            'cta_desc' => trim((string) ($data['cta_desc'] ?? '')) ?: null,
            'cta_wa_text' => trim((string) ($data['cta_wa_text'] ?? '')) ?: null,
            'cta_phone_text' => trim((string) ($data['cta_phone_text'] ?? '')) ?: null,
            'cta_email_text' => trim((string) ($data['cta_email_text'] ?? '')) ?: null,
        ]);

        return redirect()->route('admin.nri.index')->with('success', 'NRI Corner page content updated.');
    }
}
