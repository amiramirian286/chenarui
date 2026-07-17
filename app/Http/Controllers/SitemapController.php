<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

 
    
        // صفحات استاتیک مهم
        $urls[] = [
            'loc' => url('/'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0', 
        ];

        $urls[] = [
            'loc' => url('/about-us'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ];

        $urls[] = [
            'loc' => url('/services'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.5',
        ];

        $urls[] = [
            'loc' => url('/blogs'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '0.8',
        ];

        $urls[] = [
            'loc' => url('/faqs'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.4',
        ];

        $urls[] = [
            'loc' => url('/contact'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.4',
        ];

        $urls[] = [
            'loc' => url('/portfolios'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.5',
        ];

        $urls[] = [
            'loc' => url('/term'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'yearly',
            'priority' => '0.3',
        ];

        $urls[] = [
            'loc' => url('/privacy'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'yearly',
            'priority' => '0.3',
        ];

        $urls[] = [
            'loc' => url('/certificate'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'yearly',
            'priority' => '0.3',
        ];

        // صفحات خدمات سئو مهم
        $urls[] = [
            'loc' => url('/web-development'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ];

        $urls[] = [
            'loc' => url('/app-developmentt'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ];

        $urls[] = [
            'loc' => url('/seo'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.8',
        ];

        $urls[] = [
            'loc' => url('/graphic'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.5',
        ];

        $urls[] = [
            'loc' => url('/digital-marketing'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ];

        // بلاگ‌ها
        $blogs = Blog::query()
            ->whereNull('deleted_at')
            ->orderByDesc('updated_at')
            ->get();

        foreach ($blogs as $blog) {
            $urls[] = [
                'loc' => $blog->url, // از accessor مدل
                'lastmod' => optional($blog->updated_at ?? $blog->created_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        // محصولات
        $products = Product::query()
            ->orderByDesc('updated_at')
            ->get();

        foreach ($products as $product) {
            $urls[] = [
                'loc' => url("/product/{$product->id}"),
                'lastmod' => optional($product->updated_at ?? $product->created_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        $xml = view('sitemap.xml', compact('urls'))->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }
    
    public function pages()
    {
        $pages = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => url('/about-us'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/blogs'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => url('/services'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => url('/faqs'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => url('/contact'), 'priority' => '0.6', 'changefreq' => 'yearly'],
            ['loc' => url('/portfolios'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => url('/term'), 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => url('/privacy'), 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => url('/certificate'), 'priority' => '0.6', 'changefreq' => 'yearly'],
            ['loc' => url('/web-development'), 'priority' => '1.0', 'changefreq' => 'monthly'],
            ['loc' => url('/app-developmentt'), 'priority' => '1.0', 'changefreq' => 'monthly'],
            ['loc' => url('/seo'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => url('/graphic'), 'priority' => '1.0', 'changefreq' => 'monthly'],
            ['loc' => url('/digital-marketing'), 'priority' => '1.0', 'changefreq' => 'weekly'],
        ];

        return response()
            ->view('sitemap.pages', compact('pages'))
            ->header('Content-Type', 'application/xml');
    }
 
}
