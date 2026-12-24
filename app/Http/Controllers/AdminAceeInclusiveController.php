<?php

namespace App\Http\Controllers;

use App\Models\AceeInclusiveSetting;
use Illuminate\Http\Request;

class AdminAceeInclusiveController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $ai = AceeInclusiveSetting::current() ?? new AceeInclusiveSetting();

        return view('admin.acee-inclusive', compact('ai'));
    }

    public function update(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $str = fn (string $k) => trim((string) $request->input($k, '')) ?: null;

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

        $cleanStrings = function (string $key) use ($request): array {
            $rows = $request->input($key, []);
            if (! is_array($rows)) {
                return [];
            }
            return array_values(array_filter(array_map(fn ($v) => trim((string) $v), $rows), fn ($v) => $v !== ''));
        };

        AceeInclusiveSetting::updateOrCreate(['id' => 1], [
            'gap_eyebrow' => $str('gap_eyebrow'),
            'gap_title' => $str('gap_title'),
            'gap_subtitle' => $str('gap_subtitle'),
            'gap_number' => $str('gap_number'),
            'gap_stat_title' => $str('gap_stat_title'),
            'gap_stat_desc' => $str('gap_stat_desc'),
            'gap_badges' => $cleanStrings('gap_badges'),
            'gap_items' => $cleanRows('gap_items', ['title', 'icon']),
            'id_brand' => $str('id_brand'),
            'id_member_badge' => $str('id_member_badge'),
            'id_card_title' => $str('id_card_title'),
            'id_card_sub' => $str('id_card_sub'),
            'id_exclusivity' => $str('id_exclusivity'),
            'id_eyebrow' => $str('id_eyebrow'),
            'id_title' => $str('id_title'),
            'id_pillars' => $cleanRows('id_pillars', ['title', 'desc', 'icon']),
            'journey_eyebrow' => $str('journey_eyebrow'),
            'journey_title' => $str('journey_title'),
            'journey_subtitle' => $str('journey_subtitle'),
            'stages' => $cleanRows('stages', ['title', 'desc']),
            'hw_eyebrow' => $str('hw_eyebrow'),
            'hw_title' => $str('hw_title'),
            'hw_subtitle' => $str('hw_subtitle'),
            'hw_steps' => $cleanRows('hw_steps', ['title', 'desc', 'icon']),
            'app_eyebrow' => $str('app_eyebrow'),
            'app_title' => $str('app_title'),
            'app_subtitle' => $str('app_subtitle'),
            'app_cta_text' => $str('app_cta_text'),
            'app_cta_url' => $str('app_cta_url'),
            'app_features' => $cleanRows('app_features', ['tab_label', 'icon', 'module_title', 'badge', 'desc', 'foot']),
            'trust_eyebrow' => $str('trust_eyebrow'),
            'trust_title' => $str('trust_title'),
            'trust_subtitle' => $str('trust_subtitle'),
            'trust_disclaimer' => $str('trust_disclaimer'),
            'trust_items' => $cleanRows('trust_items', ['title', 'desc', 'icon']),
            'roles_eyebrow' => $str('roles_eyebrow'),
            'roles_title' => $str('roles_title'),
            'roles' => $cleanRows('roles', ['tab_label', 'title', 'subtitle', 'desc', 'icon']),
            'promise_eyebrow' => $str('promise_eyebrow'),
            'promise_title' => $str('promise_title'),
            'promise_points' => $cleanStrings('promise_points'),
            'promise_quote' => $str('promise_quote'),
            'promise_btn_text' => $str('promise_btn_text'),
            'promise_btn_url' => $str('promise_btn_url'),
            'dl_eyebrow' => $str('dl_eyebrow'),
            'dl_title' => $str('dl_title'),
            'dl_desc' => $str('dl_desc'),
            'dl_badge' => $str('dl_badge'),
            'dl_btn_text' => $str('dl_btn_text'),
            'dl_btn_url' => $str('dl_btn_url'),
            'dl_play_url' => $str('dl_play_url'),
            'dl_store_url' => $str('dl_store_url'),
        ]);

        return redirect()->route('admin.acee.index')->with('success', 'ACEE Inclusive page updated successfully.');
    }
}
