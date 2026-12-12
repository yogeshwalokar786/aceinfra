<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Faq;
use App\Models\PressClipping;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\Testimonial;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'projects' => Project::orderBy('sort_order')->get(),
            'testimonials' => Testimonial::orderBy('sort_order')->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'teamMembers' => TeamMember::orderBy('sort_order')->get(),
            'faqs' => Faq::orderBy('sort_order')->get(),
        ]);
    }

    public function projects()
    {
        return view('pages.projects', [
            'projects' => Project::orderBy('sort_order')->get(),
        ]);
    }

    public function projectDetails(string $slug = 'emerald-enclave')
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        return view('pages.project-details', [
            'project' => $project,
        ]);
    }

    public function media()
    {
        $clippings = PressClipping::orderBy('sort_order')->get();
        $publications = $clippings->groupBy('publication')->map->count();

        return view('pages.media', [
            'clippings' => $clippings,
            'publications' => $publications,
        ]);
    }

    public function careers()
    {
        return view('pages.career', [
            'careers' => Career::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
