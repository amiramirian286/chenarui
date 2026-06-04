{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0">
<channel>
    <title>چنار خیام</title>
    <link>https://chenarkhayyam.com</link>
    <description>آخرین مقالات چنار خیام</description>

    @foreach($blogs as $blog)
        <item>
            <title><![CDATA[{{ $blog->title }}]]></title>
            <link>{{ $blog->url }}</link>
            <description><![CDATA[{!! Str::limit(strip_tags($blog->short_des), 200) !!}]]></description>
            <pubDate>{{ $blog->created_at->toRfc2822String() }}</pubDate>
            <guid>{{ $blog->url }}</guid>
        </item>
    @endforeach

</channel>
</rss>
