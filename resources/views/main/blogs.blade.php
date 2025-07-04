@extends('layout.header')
@section('page_name')
    تازه ها
@endsection
@section('content')
    <x-breadcrumb title="تازه‌ها" :category="['تازه‌ها']" />
    <section class="blog-section section-b-space">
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
    </section>
@endsection
