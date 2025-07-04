@extends('layout.header')
@section('meta')
    {!! $blog->meta !!}
    <link rel="canonical" href="{{ route('blog-detail', $blog->id) }}" />

@endsection
@section('page_name')
    {{ $blog->title }}
@endsection
@section('content')
    <x-breadcrumb title="{{ $blog->title }}" :category="[$blog->title]" />

    <section class="blog-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row g-sm-4 g-3">
                <div class="col-xxl-3 col-xl-4 col-lg-5">
                    <div class="left-sidebar-box">


                        <div class="accordion left-accordion-box" id="accordionPanelsStayOpenExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true"
                                        aria-controls="panelsStayOpen-collapseOne">
                                        پست های اخیر
                                    </button>
                                </h2>
                                <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="panelsStayOpen-headingOne">
                                    <div class="accordion-body pt-0">
                                        <div class="recent-post-box">
                                            @foreach ($recent_blogs as $recent_blog)
                                                <div class="recent-box">
                                                    <a href="{{ route('blog-detail', $recent_blog->id) }}"
                                                        class="recent-image">

                                                        <img src="{{ asset('storage/'.$recent_blog->image_path) }}"
                                                            style="height: 100px; width:100%; object-fit:cover;"
                                                            class="img-fluid blur-up lazyload"
                                                            alt="{{ $recent_blog->title }}">
                                                    </a>

                                                    <div class="recent-detail">

                                                        <ul class="contain-list">
                                                            <li>
                                                                <a>دسته:
                                                                    {{ $recent_blog->category->title }}</a>
                                                            </li>
                                                        </ul>
                                                        <a href="{{ route('blog-detail', $recent_blog->id) }}">
                                                            <h5 class="recent-name">{{ $recent_blog->title }}</h5>
                                                        </a>
                                                        <h6>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($recent_blog->updated_at)) }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-9 col-xl-8 col-lg-7 ratio_50">
                    <div class="blog-detail-image rounded-3 mb-4">
                        <img src="{{ asset('storage/'.$blog->image_path) }}" class="bg-img blur-up lazyload" alt="">
                        <div class="blog-image-contain">
                            <ul class="contain-list">
                                <li>
                                    <a style="color:black">دسته: {{ $blog->category->title }}</a>
                                </li>
                            </ul>
                            <h2>{{ $blog->title }}</h2>
                            <ul class="contain-comment-list">
                                <li>
                                    <div class="user-list">
                                        <i data-feather="user"></i>
                                        <span>{{ $shop_name }}</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="user-list">
                                        <i data-feather="calendar"></i>
                                        <span>
                                            @if (!is_null($blog->updated_at))
                                                بروزرسانی شده در
                                                <span>{{ \Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime($blog->updated_at)) }}</span>
                                            @else
                                                ثبت شده در
                                                <span>{{ \Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime($blog->created_at)) }}</span>
                                            @endif
                                        </span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="blog-detail-contain aten">
                        <div class="blog-details-quote aten2">
                            <h3>{!! $blog->short_des !!}</h3>
                            @if (!is_null($blog->document_path) && !empty($blog->document_path))
                                <a class="pdf-download" href="/storage/{{ $blog->document_path }}">دانلود فایل PDF</a>
                            @endif
                        </div>
                        @if (!is_null($blog->audio_path) && !empty($blog->audio_path))
                            <audio controls style="width: 100%">
                                <source src="{{ asset('storage/'.$blog->audio_path) }}" type="audio/mpeg">
                            </audio>
                        @endif
                        @if (!is_null($blog->video_path) && !empty($blog->video_path))
                            <video width="100%" height="auto" controls>
                                <source src="{{ asset('storage/'.$blog->video_path) }}" type="video/mp4">
                            </video>
                        @endif
                        {!! $blog->des !!}
                    </div>
                </div>
            </div>
        </div>

        
        @if ($blog->tags->count() > 0)
            <div class="container-fluid-lg mt-5">
                <div class="title">
                    <h2>برچسب‌ها</h2>
                </div><br>
                @foreach ($blog->tags as $tag)
                    <span style="border: solid 1px #5d6676; padding: 5px 15px; margin: 5px; border-radius: 5px;">
                        {{ $tag->title }}
                    </span>
                @endforeach
            </div>
        @endif

    </section>

    <style>
        .aten p img {
            height: auto !important;
            width: 100% !important;
            border-radius: 12px !important;
        }

        .aten img {

            border-radius: 12px !important;
        }

        .aten2 p {
            color: white !important;
        }

        .pdf-download {}

        .pdf-download:hover {
            color: #fff
        }
    </style>
@endsection
