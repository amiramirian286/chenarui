<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function rss()
    {
        $blogs = Blog::latest()->take(50)->get();

        $xml = view('feed.rss', compact('blogs'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function json()
    {
        $blogs = Blog::latest()->take(50)->get();

        $feed = [
            "version" => "https://jsonfeed.org/version/1",
            "title" => "چنار خیام",
            "home_page_url" => "https://chenarkhayyam.com",
            "feed_url" => "https://chenarkhayyam.com/feed/json",
            "items" => []
        ];

        foreach ($blogs as $blog) {
            $feed["items"][] = [
                "id" => $blog->id,
                "url" => $blog->url,
                "title" => $blog->title,
                "content_text" => strip_tags($blog->short_des),
                "date_published" => $blog->created_at->toIso8601String(),
            ];
        }

        return response()->json($feed);
    }
}
