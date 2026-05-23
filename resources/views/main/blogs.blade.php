@extends('layout.header')
@section('page_name')
    جدیدترین مطالب برنامه نویسی را در وبلاگ چنار خیام بخوانید
@endsection
@section('content')
    

    <x-breadcrumb title="وبلاگ" :category="['وبلاگ']" subtitle="جدیدترین مطالب مربوط به برنامه نویسی و حوزه دیجیتال در چنار خیام" />

    {{-- <section class="blog-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row g-4">
                <div class="col-xxl-9 col-xl-8 col-lg-7 order-lg-2">
                    <div class="row g-4 ratio_65">

                        @foreach ($blogs as $blog)
                            <x-main-blog :blog="$blog" />
                        @endforeach
                    </div>
                    <div class="pagination" style="align-items: center;justify-content: center;margin-top: 21px;">
                        {{ $blogs->links() }}
                    </div>
                </div>

                <div class="col-xxl-3 col-xl-4 col-lg-5 order-lg-1">
                    <div class="left-sidebar-box wow fadeInUp">



                        @if ($recent_blogs->count() > 0)
                        <div class="accordion left-accordion-box" id="accordionPanelsStayOpenExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true"
                                        aria-controls="panelsStayOpen-collapseOne">
                                        مقالات اخیر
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
                                                        <img src="{{ asset('storage/'. $recent_blog->image_path) }}"
                                                            style="height: 100px; width:100%; object-fit:cover;"
                                                            class="img-fluid blur-up lazyload"
                                                            alt="{{ $recent_blog->title }}">
                                                    </a>

                                                    <div class="recent-detail">
                                                        <a href="{{ route('blog-detail', $recent_blog->id) }}">
                                                            <h5 class="recent-name">{{ $recent_blog->title }}</h5>
                                                        </a>
                                                        <h6>
                                                            {{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($recent_blog->updated_at)) }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            @endforeach
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <section>

        <div class="container pb-5 mb-3">
            <div class="row">
                <div class="col-lg-3">

                    <a class="offcanvas-toggle" href="#blog-sidebar" data-toggle="offcanvas"><i
                            class="fe-icon-sidebar"></i></a>

                    <aside class="offcanvas-container" id="blog-sidebar">
                        <div class="offcanvas-scrollable-area px-4 pt-5 px-lg-0 pt-lg-0"><span class="offcanvas-close"><i
                                    class="fe-icon-x"></i></span>
                            {{-- <div class="widget widget-categories">
                                <h4 class="widget-title">دسته بندی ها</h4>
                                <ul>
                                    @foreach ($blog_categories as $category)
                                    
                                        <li><a href="#technology" data-toggle="collapse">{{ $category->title }}<span>&nbsp;(۴۵)</span></a>
                                            <div class="collapse show" id="technology">
                                                <ul>
                                                    <li><a href="#">بررسی گجت ها<span>&nbsp;(۲۲)</span></a></li>
                                                    <li><a href="#">رباتیک و هوش مصنوعی<span>&nbsp;(۱۰)</span></a></li>
                                                    <li><a href="#">گرایش‌های فناورانه<span>&nbsp;(۱۳)</span></a></li>
                                                </ul>
                                            </div>
                                        </li> 
                                    @endforeach
                                </ul>
                            </div> --}}

                            <div class="widget widget-featured-posts-carousel">
                                <h4 class="widget-title">نوشته های اخیر</h4>
                                <div class="owl-carousel"
                                    data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: false, &quot;dots&quot;: true, &quot;margin&quot;: 10, &quot;loop&quot;: true }">
                                    @foreach ($recent_blogs as $recent_blog)
                                        <a class="featured-post" href="{{ route('blog-detail',$recent_blog->id) }}">
                                            <div class="featured-post-thumb"><img src="{{asset("storage/".$recent_blog->image_path)}}"
                                                    alt="{{$recent_blog->alt}}" />
                                            </div>
                                            <div class="featured-post-info">
                                                <div class="featured-post-meta"><span class="text-primary opacity-70"><i
                                                            class="fe-icon-clock"></i>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($recent_blog->updated_at)) }}</span><span
                                                        class="mr-3"></div>
                                                <div class="featured-post-title">
                                                    {!! Str::words(strip_tags($recent_blog->des), 5, ' ...') !!}
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="widget">
                                <h4 class="widget-title">برچسب‌ها</h4>
                                @foreach ($tags as $tag)
                                
                                    <a class="tag-link" href="#">{{$tag->title}}</a>
                                @endforeach
                                
                            </div>
                        </div>
                    </aside>
                </div>
                <div class="col-lg-9">
                    <div class="isotope-grid cols-2">
                        <div class="gutter-sizer"></div>
                        <div class="grid-sizer"></div>
                        @foreach ($blogs as $blog)
                            <x-main-blog :blog="$blog" />
                        @endforeach
                    </div>
                    <div class="pt-2">
                        <!-- Pagination-->
                        <nav class="pagination">
                            {{-- <a class="prev-btn" href="#"><i
                                    class="fe-icon-chevron-right"></i>قبل</a>
                            <ul class="pages">
                                <li class="d-block d-sm-none w-100">۲ / ۱۸</li>
                                <li class="d-none d-sm-inline-block"><a href="#">۱</a></li>
                                <li class="d-none d-sm-inline-block active"><a href="#">۲</a></li>
                                <li class="d-none d-sm-inline-block"><a href="#">۳</a></li>
                                <li class="d-none d-sm-inline-block"><a href="#">۴</a></li>
                                <li class="d-none d-sm-inline-block"><a href="#">۵</a></li>
                                <li class="d-none d-sm-inline-block">...</li>
                                <li class="d-none d-sm-inline-block"><a href="#">۱۸</a></li>
                            </ul><a class="next-btn" href="#">بعد<i class="fe-icon-chevron-left"></i></a> --}}
                            {{ $blogs->links() }}
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
