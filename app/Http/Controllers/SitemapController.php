<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
class SitemapController extends Controller
{
     public function index()
    {
        return response()
            ->view('sitemap.index')
            ->header('Content-Type', 'application/xml');
    }

    public function pages()
    {
        $pages = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => url('/about-us'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => url('/blogs'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => url('/services'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => url('/faqs'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/contact'), 'priority' => '0.7', 'changefreq' => 'yearly'],
            ['loc' => url('/portfolios'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => url('/term'), 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => url('/privacy'), 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => url('/certificate'), 'priority' => '0.6', 'changefreq' => 'yearly'],
            ['loc' => url('/web-development'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => url('/app-developmentt'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => url('/seo'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/graphic'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/digital-marketing'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ];

        return response()
            ->view('sitemap.pages', compact('pages'))
            ->header('Content-Type', 'application/xml');
    }

    public function blogs()
    {
        $blogs = Blog::whereNull('deleted_at')->latest()->get();

        return response()
            ->view('sitemap.blogs', compact('blogs'))
            ->header('Content-Type', 'application/xml');
    }
}
