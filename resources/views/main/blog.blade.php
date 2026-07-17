@extends('layout.header')
@section('meta')

@if(
    !empty($blog->meta) &&
    empty($blog->meta_title) &&
    empty($blog->meta_description) &&
    empty($blog->meta_keywords) &&
    empty($blog->meta_faq)
)
    {!! $blog->meta !!}
    <link rel="canonical" href="{{ $blog->url }}" />
@else



        {{-- سیستم جدید متانویسی --}}

        {{-- Meta Title --}}
        <title>{{ $blog->meta_title ?? $blog->title }}</title>

        {{-- Meta Description --}}
        <meta name="description" content="{{ $blog->meta_description ?? Str::limit(strip_tags($blog->short_des), 160) }}">

        {{-- Meta Keywords --}}
        @if(!empty($blog->meta_keywords))
            <meta name="keywords" content="{{ implode(',', $blog->meta_keywords) }}">
        @endif

        {{-- Canonical --}}
        <link rel="canonical" href="{{ $blog->url }}" />

        {{-- Open Graph --}}
        <meta property="og:title" content="{{ $blog->meta_title ?? $blog->title }}">
        <meta property="og:description" content="{{ $blog->meta_description ?? Str::limit(strip_tags($blog->short_des), 160) }}">
        <meta property="og:image" content="{{ asset('storage/' . $blog->image_path) }}">
        <meta property="og:url" content="{{ $blog->url }}">
        <meta property="og:type" content="article">

        {{-- Article OG --}}
        <meta property="article:published_time" content="{{ $blog->created_at->toIso8601String() }}">
        <meta property="article:modified_time" content="{{ $blog->updated_at->toIso8601String() }}">
        <meta property="article:section" content="{{ $blog->category?->title }}">
        @foreach($blog->tags as $tag)
            <meta property="article:tag" content="{{ $tag->title }}">
        @endforeach

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $blog->meta_title ?? $blog->title }}">
        <meta name="twitter:description" content="{{ $blog->meta_description ?? Str::limit(strip_tags($blog->short_des), 160) }}">
        <meta name="twitter:image" content="{{ asset('storage/' . $blog->image_path) }}">
        {{-- Meta Robots --}}
        <meta name="robots" content="index, follow">

        {{-- Twitter Creator / Site --}}
        <meta name="twitter:site" content="@chenarkhayam">
        <meta name="twitter:creator" content="@chenarkhayam">
        {{-- Schema.org --}}
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BlogPosting",
            "headline": "{{ $blog->meta_title ?? $blog->title }}",
            "description": "{{ $blog->meta_description ?? Str::limit(strip_tags($blog->short_des), 160) }}",
            "image": "{{ asset('storage/' . $blog->image_path) }}",
            "author": {
                "@type": "Person",
                "name": "چنار خیام"
            },
            "publisher": {
                "@type": "Organization",
                "name": "چنار خیام",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('assets/images/logo.webp') }}"
                }
            },
            "datePublished": "{{ $blog->created_at->toIso8601String() }}",
            "dateModified": "{{ $blog->updated_at->toIso8601String() }}",
            "mainEntityOfPage": "{{ $blog->url }}"
        }
        </script>

        {{-- Breadcrumb Schema --}}
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "صفحه اصلی",
                    "item": "{{ route('index') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "وبلاگ",
                    "item": "{{ route('blogs') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "{{ $blog->title }}",
                    "item": "{{ $blog->url }}"
                }
            ]
        }
        </script>

        {{-- FAQ Schema --}}
        @if(!empty($blog->meta_faq))
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                @foreach($blog->meta_faq as $index => $faq)
                    {
                        "@type": "Question",
                        "name": "{{ $faq['question'] }}",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "{{ $faq['answer'] }}"
                        }
                    }@if(!$loop->last),@endif
                @endforeach
            ]
        }
        </script>
        

        {{-- WebSite Schema + SearchAction --}}
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "چنار خیام",
            "url": "https://chenarkhayyam.com",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "https://chenarkhayyam.com/search?q={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
        </script>

        {{-- Organization Schema (Full Version) --}}
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "چنار خیام",
            "url": "https://chenarkhayyam.com",
            "logo": "https://chenarkhayyam.com/assets/images/logo.webp",
            "email": "info@chenarkhayyam.com",
            "telephone": [
                "021-26371672",
                "021-26371682"
            ],
            "sameAs": [
                "https://www.instagram.com/chenarkhayam?igsh=ODV6aWo5YncyMno3",
                "https://www.linkedin.com/in/chenar-khayyam"
            ]
        }
        </script>

        {{-- Article Schema (in addition to BlogPosting) --}}
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Article",
            "headline": "{{ $blog->meta_title ?? $blog->title }}",
            "description": "{{ $blog->meta_description ?? Str::limit(strip_tags($blog->short_des), 160) }}",
            "image": "{{ asset('storage/' . $blog->image_path) }}",
            "author": {
                "@type": "Person",
                "name": "چنار خیام"
            },
            "publisher": {
                "@type": "Organization",
                "name": "چنار خیام",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://chenarkhayyam.com/assets/images/logo.webp"
                }
            },
            "datePublished": "{{ $blog->created_at->toIso8601String() }}",
            "dateModified": "{{ $blog->updated_at->toIso8601String() }}",
            "mainEntityOfPage": "{{ $blog->url }}"
        }
        </script>

        @endif

    @endif

@endsection

@section('content')
<link rel="stylesheet" media="screen" href="{{ asset('assets/css/blog-style.css') }}">

    <div class="page-title d-flex" aria-label="Page title"
        style="background-image: url({{ asset('assets/img/page-title/blog-pattern.jpg') }}); margin-bottom: -3rem !important;">
        <div class="container text-right align-self-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">صفحه اصلی</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route("blogs")}}">وبلاگ</a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">{{ $blog->title }}</a>
                    </li>
                </ol>
            </nav>
            <h1 class="page-title-heading" style="text-align: center;">{{ $blog->title }}</h1>
        </div>
    </div>

    <div class="container pb-5 mb-3">
        <div class="row">
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center pb-3">
                    <div><a class="scroll-to post-author" href="#author">
                            <div class="post-author-name">امیر امیریان</div>
                        </a></div>

                    <div class="post-meta">
                        <span class="text-sm"><i class="fe-icon-clock"></i>
                            {{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($blog->updated_at)) }}</span>
                    </div>

                </div>
                <hr class="mb-4">
                <!-- Carousel-->
                <div class="owl-carousel"
                    data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: true, &quot;dots&quot;: true, &quot;loop&quot;: true }">
                    <img src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->alt }}" />
                </div>

                <br>
                <div id="pos-article-text-90214"></div>

                <p class="pb-3">

                    {!! $blog->short_des !!}
                </p>
                <h4>

                   {{ $blog->title }}
                </h4>




                <div class="pb-4 aten">
                {!! $blog->des !!}
                    

                </div>

                
            </div>
            <div class="col-lg-3">
                <a class="offcanvas-toggle" href="#blog-single-sidebar" data-toggle="offcanvas"><i class="fe-icon-sidebar"></i></a>
                <aside class="offcanvas-container" id="blog-single-sidebar">
                    <div class="offcanvas-scrollable-area px-4 pt-5 px-lg-0 pt-lg-0">
                        <span class="offcanvas-close"><i class="fe-icon-x"></i></span>
                        <div class="widget widget-featured-posts">
                            <h4 class="widget-title"> نوشته های اخیر</h4>
                            @foreach ($recent_blogs as $recent)
                            
                     <a class="featured-post" href="{{ $recent->url }}">

                                <div class="featured-post-thumb">
                                    <img src="{{ asset("storage/". $recent->image_path ) }}" alt="{{ $recent->alt }}"/>
                                </div>
                                <div class="featured-post-info">
                                <div class="featured-post-meta"><span class="text-primary opacity-70"><i class="fe-icon-clock"></i> {{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($recent->updated_at)) }}</span></div>
                                
                                
                                <div class="featured-post-title" href="{{ $recent->url }}">{{ $recent->title }}</div>
                                
                                </div>
                            </a>
                            @endforeach
                        </div>

                    </div>
                </aside>
            </div>
            <div class="col-lg-12">
<div class="d-sm-flex align-items-center border-top border-bottom mb-5 py-2">

                    @foreach ($blog->tags as $tag)
                         <a class="tag-link" href="#">{{$tag->title}}</a>
                    @endforeach



                </div>

            </div>
        </div>
    </div>

    <div class="container pt-3 pb-5">
        <h3 class="h4 text-center pb-4">دیگر مطالب وبلاگ</h3>
        <div class="owl-carousel carousel-flush" data-owl-carousel="{ &quot;rtl&quot;: true,&quot;nav&quot;: false, &quot;dots&quot;: true,&quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;576&quot;:{&quot;items&quot;:2},&quot;768&quot;:{&quot;items&quot;:3},&quot;991&quot;:{&quot;items&quot;:4},&quot;1200&quot;:{&quot;items&quot;:4}} }">
            @foreach ($blogs_asc as $item )
            
            <div class="product-card mx-auto mb-5 pt-0">
              <a class="product-thumb" href="{{ $item->url }}">
<img style="height: 150px;object-fit: cover;" src="{{ asset("storage/".$item->image_path) }}" alt="{{ $item->alt }}"/></a>
                <div class="product-card-body" style="min-height: 150px"><a class="product-meta" href="">{{ $item->category?->title }}</a>
                    <h5 class="product-title" style="font-family: 'IRANSans !important';"><a style="font-family: 'IRANSans';" href="{{ $item->url }}">{{ $item->title }}</a></h5>
                    <span  style="font-family: 'IRANSans'">
                        <i class="fe-icon-clock" >

                        </i>
                        {{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($item->updated_at)) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
