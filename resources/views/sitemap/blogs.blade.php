{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($blogs as $blog)
    <url>
        <loc>{{ $blog->url }}</loc>
        @if($blog->updated_at)
            <lastmod>{{ $blog->updated_at->toIso8601String() }}</lastmod>
        @elseif($blog->created_at)
            <lastmod>{{ $blog->created_at->toIso8601String() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
@endforeach
</urlset>
