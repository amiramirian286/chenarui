@extends('layout.header')
@section('meta')
    {!! $blog->meta !!}
    <link rel="canonical" href="{{ route('blog-detail', $blog->id) }}" />
@endsection
@section('page_name')
    {{ $blog->title }}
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
                            
                                <a class="featured-post" href="{{ route('blog-detail',$recent->id) }}">
                                <div class="featured-post-thumb">
                                    <img src="{{ asset("storage/". $recent->image_path ) }}" alt="{{ $recent->alt }}"/>
                                </div>
                                <div class="featured-post-info">
                                <div class="featured-post-meta"><span class="text-primary opacity-70"><i class="fe-icon-clock"></i> {{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($recent->updated_at)) }}</span></div>
                                
                                
                                <div class="featured-post-title" href="{{ route('blog-detail',$recent->id) }}">{{ $recent->title }}</div>
                                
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
                <a class="product-thumb" href="{{ route('blog-detail',$item->id) }}"><img style="height: 150px;object-fit: cover;" src="{{ asset("storage/".$item->image_path) }}" alt="{{ $item->alt }}"/></a>
                <div class="product-card-body" style="min-height: 150px"><a class="product-meta" href="">{{ $item->category?->title }}</a>
                    <h5 class="product-title" style="font-family: 'IRANSans !important';"><a style="font-family: 'IRANSans';" href="{{ route('blog-detail',$item->id) }}">{{ $item->title }}</a></h5>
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
