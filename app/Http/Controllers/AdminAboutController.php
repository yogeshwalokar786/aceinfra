<?php

namespace App\Http\Controllers;

use App\Models\AboutSetting;
use App\Models\Faq;
use Illuminate\Http\Request;

class AdminAboutController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $about = AboutSetting::first() ?? new AboutSetting();
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.about', compact('about', 'faqs'));
    }

    public function update(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'story_eyebrow' => ['nullable', 'string', 'max:120'],
            'story_title' => ['nullable', 'string', 'max:255'],
            'story_p1' => ['nullable', 'string'],
            'story_p2' => ['nullable', 'string'],
            'story_image' => ['nullable', 'string', 'max:255'],
            'story_btn1_text' => ['nullable', 'string', 'max:120'],
            'story_btn1_url' => ['nullable', 'string', 'max:255'],
            'story_btn2_text' => ['nullable', 'string', 'max:120'],
            'story_btn2_url' => ['nullable', 'string', 'max:255'],
            'vm_eyebrow' => ['nullable', 'string', 'max:120'],
            'vm_title' => ['nullable', 'string', 'max:255'],
            'vm_subtitle' => ['nullable', 'string'],
            'vision_title' => ['nullable', 'string', 'max:120'],
            'vision_text' => ['nullable', 'string'],
            'mission_title' => ['nullable', 'string', 'max:120'],
            'mission_text' => ['nullable', 'string'],
            'pillars_eyebrow' => ['nullable', 'string', 'max:120'],
            'pillars_title' => ['nullable', 'string', 'max:255'],
            'faq_eyebrow' => ['nullable', 'string', 'max:120'],
            'faq_title' => ['nullable', 'string', 'max:255'],
            'faq_subtitle' => ['nullable', 'string'],
            'faq_btn_text' => ['nullable', 'string', 'max:120'],
            'faq_btn_url' => ['nullable', 'string', 'max:255'],
        ]);

        $cleanPoints = function (string $key) use ($request): array {
            $rows = $request->input($key, []);
            if (! is_array($rows)) {
                return [];
            }
            return array_values(array_filter(array_map(fn ($v) => trim((string) $v), $rows), fn ($v) => $v !== ''));
        };

        $rawPillars = $request->input('pillars', []);
        $pillars = [];
        if (is_array($rawPillars)) {
            foreach ($rawPillars as $p) {
                if (! is_array($p)) {
                    continue;
                }
                $title = trim((string) ($p['title'] ?? ''));
                $desc = trim((string) ($p['desc'] ?? ''));
                if ($title === '' && $desc === '') {
                    continue;
                }
                $pillars[] = [
                    'icon' => trim((string) ($p['icon'] ?? '')) ?: 'fa-scale-balanced',
                    'title' => $title,
                    'desc' => $desc,
                ];
            }
        }

        AboutSetting::updateOrCreate(['id' => 1], [
            'story_eyebrow' => trim((string) ($data['story_eyebrow'] ?? '')) ?: null,
            'story_title' => trim((string) ($data['story_title'] ?? '')) ?: null,
            'story_p1' => trim((string) ($data['story_p1'] ?? '')) ?: null,
            'story_p2' => trim((string) ($data['story_p2'] ?? '')) ?: null,
            'story_image' => trim((string) ($data['story_image'] ?? '')) ?: null,
            'story_btn1_text' => trim((string) ($data['story_btn1_text'] ?? '')) ?: null,
            'story_btn1_url' => trim((string) ($data['story_btn1_url'] ?? '')) ?: null,
            'story_btn2_text' => trim((string) ($data['story_btn2_text'] ?? '')) ?: null,
            'story_btn2_url' => trim((string) ($data['story_btn2_url'] ?? '')) ?: null,
            'vm_eyebrow' => trim((string) ($data['vm_eyebrow'] ?? '')) ?: null,
            'vm_title' => trim((string) ($data['vm_title'] ?? '')) ?: null,
            'vm_subtitle' => trim((string) ($data['vm_subtitle'] ?? '')) ?: null,
            'vision_title' => trim((string) ($data['vision_title'] ?? '')) ?: null,
            'vision_text' => trim((string) ($data['vision_text'] ?? '')) ?: null,
            'vision_points' => $cleanPoints('vision_points'),
            'mission_title' => trim((string) ($data['mission_title'] ?? '')) ?: null,
            'mission_text' => trim((string) ($data['mission_text'] ?? '')) ?: null,
            'mission_points' => $cleanPoints('mission_points'),
            'pillars_eyebrow' => trim((string) ($data['pillars_eyebrow'] ?? '')) ?: null,
            'pillars_title' => trim((string) ($data['pillars_title'] ?? '')) ?: null,
            'pillars' => $pillars,
            'faq_eyebrow' => trim((string) ($data['faq_eyebrow'] ?? '')) ?: null,
            'faq_title' => trim((string) ($data['faq_title'] ?? '')) ?: null,
            'faq_subtitle' => trim((string) ($data['faq_subtitle'] ?? '')) ?: null,
            'faq_btn_text' => trim((string) ($data['faq_btn_text'] ?? '')) ?: null,
            'faq_btn_url' => trim((string) ($data['faq_btn_url'] ?? '')) ?: null,
        ]);

        // Sync FAQs table
        $rawFaqs = $request->input('faqs', []);
        Faq::query()->delete();
        if (is_array($rawFaqs)) {
            $order = 1;
            foreach ($rawFaqs as $f) {
                if (! is_array($f)) {
                    continue;
                }
                $q = trim((string) ($f['question'] ?? ''));
                $a = trim((string) ($f['answer'] ?? ''));
                if ($q === '' || $a === '') {
                    continue;
                }
                Faq::create([
                    'question' => $q,
                    'answer' => $a,
                    'sort_order' => $order++,
                ]);
            }
        }

        return redirect()->route('admin.about.index')->with('success', 'About page content & FAQs updated.');
    }
}
