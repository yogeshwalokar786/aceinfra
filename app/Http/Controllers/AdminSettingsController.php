<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminSettingsController extends Controller
{
    private const SEO_PAGES = [
        'home' => 'Home Page',
        'about' => 'About Us',
        'projects' => 'All Projects',
        'media' => 'Media & Press',
        'careers' => 'Careers',
        'nri' => 'NRI Corner',
        'contact' => 'Contact Us',
    ];

    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $settings = SiteSetting::first() ?? new SiteSetting(['preloader_active' => true]);
        $seoPages = self::SEO_PAGES;

        $crawlerFiles = [];
        foreach (['sitemap' => 'sitemap.xml', 'robots' => 'robots.txt', 'llms' => 'llms.txt'] as $k => $filename) {
            $fullPath = public_path($filename);
            $exists = File::exists($fullPath);
            $crawlerFiles[$k] = [
                'filename' => $filename,
                'exists' => $exists,
                'size' => $exists ? File::size($fullPath) : 0,
                'updated_at' => $exists ? date('d M Y, h:i A', File::lastModified($fullPath)) : null,
                'url' => url('/' . $filename),
            ];
        }

        return view('admin.settings', compact('settings', 'seoPages', 'crawlerFiles'));
    }

    public function update(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $data = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'header_logo' => ['nullable', 'string', 'max:255'],
            'footer_logo' => ['nullable', 'string', 'max:255'],
            'favicon' => ['nullable', 'string', 'max:255'],
            'footer_about' => ['nullable', 'string'],
            'footer_rera_note' => ['nullable', 'string', 'max:255'],
            'footer_copyright' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'string', 'max:255'],
            'nri_email' => ['nullable', 'string', 'max:255'],
            'office_address' => ['nullable', 'string', 'max:500'],
            'office_hours' => ['nullable', 'string', 'max:120'],
            'office_lat' => ['nullable', 'string', 'max:40'],
            'office_lng' => ['nullable', 'string', 'max:40'],
            'contact_eyebrow' => ['nullable', 'string', 'max:120'],
            'contact_heading' => ['nullable', 'string', 'max:255'],
            'contact_intro' => ['nullable', 'string'],
            'direct_eyebrow' => ['nullable', 'string', 'max:120'],
            'direct_heading' => ['nullable', 'string', 'max:255'],
            'direct_intro' => ['nullable', 'string'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'sitemap_file' => ['nullable', 'file', 'extensions:xml', 'max:10240'],
            'robots_file' => ['nullable', 'file', 'extensions:txt', 'max:2048'],
            'llms_file' => ['nullable', 'file', 'extensions:txt,md', 'max:5120'],
        ]);

        foreach (['sitemap' => 'sitemap.xml', 'robots' => 'robots.txt', 'llms' => 'llms.txt'] as $k => $filename) {
            $destPath = public_path($filename);
            if ($request->hasFile($k . '_file') && $request->file($k . '_file')->isValid()) {
                if (File::exists($destPath)) {
                    File::delete($destPath);
                }
                $request->file($k . '_file')->move(public_path(), $filename);
            } elseif ($request->boolean('remove_' . $k) && File::exists($destPath)) {
                File::delete($destPath);
            }
        }

        $rawSeo = $request->input('pages_seo', []);
        $pagesSeo = [];
        foreach (array_keys(self::SEO_PAGES) as $key) {
            $row = is_array($rawSeo[$key] ?? null) ? $rawSeo[$key] : [];
            $pagesSeo[$key] = [
                'meta_title' => trim((string) ($row['meta_title'] ?? '')) ?: null,
                'meta_description' => trim((string) ($row['meta_description'] ?? '')) ?: null,
                'meta_keywords' => trim((string) ($row['meta_keywords'] ?? '')) ?: null,
                'meta_robots' => trim((string) ($row['meta_robots'] ?? '')) ?: 'index, follow',
                'canonical_url' => trim((string) ($row['canonical_url'] ?? '')) ?: null,
                'og_title' => trim((string) ($row['og_title'] ?? '')) ?: null,
                'og_description' => trim((string) ($row['og_description'] ?? '')) ?: null,
                'og_image' => trim((string) ($row['og_image'] ?? '')) ?: null,
                'schema_json' => trim((string) ($row['schema_json'] ?? '')) ?: null,
            ];
        }

        SiteSetting::updateOrCreate(['id' => 1], [
            'site_name' => trim((string) ($data['site_name'] ?? '')) ?: 'Ace Infra Private Limited',
            'header_logo' => trim((string) ($data['header_logo'] ?? '')) ?: 'assets/img/Ace-logo.webp',
            'footer_logo' => trim((string) ($data['footer_logo'] ?? '')) ?: 'assets/img/Ace-logo.webp',
            'favicon' => trim((string) ($data['favicon'] ?? '')) ?: null,
            'preloader_active' => $request->boolean('preloader_active'),
            'footer_about' => trim((string) ($data['footer_about'] ?? '')) ?: null,
            'footer_rera_note' => trim((string) ($data['footer_rera_note'] ?? '')) ?: null,
            'footer_copyright' => trim((string) ($data['footer_copyright'] ?? '')) ?: null,
            'phone' => trim((string) ($data['phone'] ?? '')) ?: '+91 84469 15896',
            'whatsapp' => trim((string) ($data['whatsapp'] ?? '')) ?: '918446915896',
            'email' => trim((string) ($data['email'] ?? '')) ?: 'aceeinfrapvtltd@gmail.com',
            'nri_email' => trim((string) ($data['nri_email'] ?? '')) ?: null,
            'office_address' => trim((string) ($data['office_address'] ?? '')) ?: null,
            'office_hours' => trim((string) ($data['office_hours'] ?? '')) ?: null,
            'office_lat' => trim((string) ($data['office_lat'] ?? '')) ?: '21.114222',
            'office_lng' => trim((string) ($data['office_lng'] ?? '')) ?: '79.073417',
            'contact_eyebrow' => trim((string) ($data['contact_eyebrow'] ?? '')) ?: null,
            'contact_heading' => trim((string) ($data['contact_heading'] ?? '')) ?: null,
            'contact_intro' => trim((string) ($data['contact_intro'] ?? '')) ?: null,
            'direct_eyebrow' => trim((string) ($data['direct_eyebrow'] ?? '')) ?: null,
            'direct_heading' => trim((string) ($data['direct_heading'] ?? '')) ?: null,
            'direct_intro' => trim((string) ($data['direct_intro'] ?? '')) ?: null,
            'instagram_url' => trim((string) ($data['instagram_url'] ?? '')) ?: null,
            'linkedin_url' => trim((string) ($data['linkedin_url'] ?? '')) ?: null,
            'youtube_url' => trim((string) ($data['youtube_url'] ?? '')) ?: null,
            'facebook_url' => trim((string) ($data['facebook_url'] ?? '')) ?: null,
            'pages_seo' => $pagesSeo,
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Site settings, contact details, logos, and SEO saved.');
    }
}
