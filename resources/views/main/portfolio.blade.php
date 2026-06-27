@extends('layout.header')
@section('meta')
    {!! $portfolio->meta !!}
    <link rel="canonical" href="{{ route('portfolio-detail', $portfolio->id) }}" />
@endsection
@section('page_name')
    {{ $portfolio->title }}
@endsection
@section('content')
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/blog-style.css') }}">
    <x-breadcrumb title="نمونه کار" :category="['نمونه کار']" subtitle="{{ $portfolio->title }}" />
    <div class="container pb-5">
        <!-- Project Gallery-->
        <div class="post-meta pb-3"><span class="text-sm ml-0"><i class="fe-icon-clock"></i>{{ \Morilog\Jalali\CalendarUtils::strftime('Y/m/d', strtotime($portfolio->updated_at)) }}</span><a class="text-sm" href="#"><i class="fe-icon-bookmark"></i>{{ $portfolio->portfolio_category?->title }}</a></div>
        <div class="owl-carousel" data-owl-carousel="{ &quot;rtl&quot;: true, &quot;nav&quot;: true, &quot;dots&quot;: true, &quot;loop&quot;: true }">
            <img src="{{ asset("storage/".$portfolio->image_path) }}" alt="{{$portfolio->title}}"/>
            
            @foreach ($portfolio->portfolio_galleries as $portfolio_gallery)
                <img src="{{ asset("storage/".$portfolio_gallery->image_path) }}" alt="{{$portfolio->title}}"/>
            @endforeach
        </div>
        <!-- Project Details-->
        <div class="row pt-4">   
          <div class="col-lg-4">
            <div class="widget">
              <h2 class="widget-title">مشتری</h2>
              <ul class="list-unstyled mb-0">
                <li><span class="text-muted">نام:</span><span class="font-weight-medium">{{$portfolio->customer_name}}</span></li>
                <li><span class="text-muted">خدمات:</span><span class="font-weight-medium">{{ $portfolio->customer_service }}</span></li>
                <li><span class="text-muted">وب سایت:</span><a class="navi-link font-weight-medium" href="{{ $portfolio->link }}">{{ $portfolio->link }}</a></li>
                @if($portfolio->application_link) <li><span class="text-muted">دانلود اپلیکیشن</span><a class="navi-link font-weight-medium" href="{{$portfolio->application_link}}">{{ $portfolio->application_link }}</a></li> @endif
              </ul>
            </div>
            <div class="widget">
              <h2 class="widget-title">هدف</h2>
              <p class="text-muted mb-0">{{ $portfolio->goal }}</p>
            </div>
            <div class="widget">
              <h2 class="widget-title">ابزار و تکنولوژی استفاده شده</h2>
              <p class="text-muted">{{ $portfolio->technical_info }}</p>
            </div>
            {{-- <div class="widget mb-4">
              <h2 class="widget-title">دانلود</h2>
              <a class="market-btn apple-btn ml-3 mb-3" href="#">
                <span class="mb-subtitle">Download on the</span><span class="mb-title">App Store</span></a><a class="market-btn google-btn ml-3 mb-3" href="#"><span class="mb-subtitle">Download on the</span><span class="mb-title">Google Play</span></a>
            </div> --}}
          </div>
          <div class="col-lg-8">
            <div class="widget">
              <h2 class="widget-title">توضیحات</h2>
              {!! $portfolio->descriptions !!}
            </div>
          </div>
        </div>
       
         
      </div>
@endsection
