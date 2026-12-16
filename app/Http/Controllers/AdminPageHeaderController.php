<?php

namespace App\Http\Controllers;

use App\Models\PageHeader;
use Illuminate\Http\Request;

class AdminPageHeaderController extends Controller
{
    private array $defaults = [
        'about' => [
            'label' => 'About Us',
            'breadcrumb_label' => 'About Us',
            'title' => 'Building <span>Clear-Title</span> Landmarks Since 2008',
            'subtitle' => 'Ace Infra Private Limited is a plotted development and urban infrastructure company dedicated to transparent land ownership and enduring civil quality.',
        ],
        'projects' => [
            'label' => 'Projects',
            'breadcrumb_label' => 'Projects',
            'title' => 'Sanctioned <span>Residential Layouts</span>',
            'subtitle' => 'Explore clear-title residential plotted layouts in Nagpur with ready paved roads, demarcated boundaries, and direct brochure & map access.',
        ],
        'media' => [
            'label' => 'Media & Press',
            'breadcrumb_label' => 'Media',
            'title' => 'Drone Tours &amp; <span>Site Gallery</span>',
            'subtitle' => 'Inspect real site progress, completed entrance boulevards, road infrastructure, and aerial walkthroughs across our active layouts.',
        ],
        'careers' => [
            'label' => 'Careers',
            'breadcrumb_label' => 'Careers',
            'title' => 'Build Your <span>Career</span> With Us',
            'subtitle' => 'Join Nagpur’s trusted residential land developer across civil engineering, legal compliance, and plotted advisory.',
        ],
        'nri-corner' => [
            'label' => 'NRI Corner',
            'breadcrumb_label' => 'NRI Corner',
            'title' => 'Global <span>NRI Investment</span> Desk',
            'subtitle' => 'Acquire 100% clear-title residential plots in Nagpur from anywhere in the world — with FEMA-compliant banking, live drone & video tours, and Power of Attorney registration support.',
        ],
        'contact' => [
            'label' => 'Contact Us',
            'breadcrumb_label' => 'Contact',
            'title' => 'Connect With <span>Our Advisory Desk</span>',
            'subtitle' => 'Schedule a guided site visit, request Town Planning sanctions, or speak directly with our Wardha Road office.',
        ],
    ];

    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $saved = PageHeader::all()->keyBy('page_key');
        $headers = collect($this->defaults)->map(function ($def, $key) use ($saved) {
            $row = $saved->get($key);
            return (object) [
                'page_key' => $key,
                'label' => $def['label'],
                'breadcrumb_label' => $row?->breadcrumb_label ?: $def['breadcrumb_label'],
                'title' => $row?->title ?: $def['title'],
                'subtitle' => $row?->subtitle ?: $def['subtitle'],
                'bg_image' => $row?->bg_image,
            ];
        });

        return view('admin.page-headers', compact('headers'));
    }

    public function update(Request $request, string $pageKey)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        if (! array_key_exists($pageKey, $this->defaults)) {
            abort(404);
        }

        $data = $request->validate([
            'breadcrumb_label' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:500'],
            'subtitle' => ['required', 'string', 'max:1000'],
            'bg_image' => ['nullable', 'string', 'max:255'],
        ]);

        PageHeader::updateOrCreate(
            ['page_key' => $pageKey],
            [
                'breadcrumb_label' => trim($data['breadcrumb_label']),
                'title' => trim($data['title']),
                'subtitle' => trim($data['subtitle']),
                'bg_image' => trim((string) ($data['bg_image'] ?? '')) ?: null,
            ]
        );

        return redirect()->route('admin.headers.index')->with('success', $this->defaults[$pageKey]['label'] . ' header updated successfully.');
    }
}
