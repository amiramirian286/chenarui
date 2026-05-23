@extends('layout.header')
@section('page_name')
    نمونه کار های وب سایت و اپلیکیشن | چنار خیام
@endsection
@section('content')
<x-breadcrumb title="نمونه کار" :category="['نمونه کار']" subtitle="نمونه وب سایت و اپلیکیشن شرکت چنار خیام" />

<div class="container pb-5 mb-3">
<ul class="nav nav-tabs nav-tabs-style-2 nav-tabs-bordered" role="tablist">
  <li class="nav-item"><a class="nav-link active" href="#" data-filter="*">همه<sup></sup></a></li>
  @foreach ($portfolio_categories as $portfolio_category )
  
  <li class="nav-item"><a class="nav-link" href="#" data-filter=".category-{{ $portfolio_category->id }}">{{ $portfolio_category->title }}<sup></sup></a></li> 
  @endforeach
  
</ul>
 
<div class="isotope-grid filter-grid cols-3">
    <div class="gutter-sizer"></div>
          <div class="grid-sizer"></div>
           @foreach ($portfolios as $portfoli)
           
            <div class="grid-item category-{{ $portfoli->portfolio_category_id }}  mb-30 pb-2">
                <div class="card portfolio-card"><a class="portfolio-thumb" href="{{ route("portfolio-detail", $portfoli->id) }}"  rel="nofollow"><img src="{{ asset("storage/".$portfoli->image_path) }}" /></a>
                <div class="card-body">
                    <div class="portfolio-meta"><span><i class="fe-icon-user"></i>چنار خیام </span></div>
                    <h5 class="portfolio-title"><a href="{{ route("portfolio-detail", $portfoli->id) }}"  rel="nofollow">{{ $portfoli->title }}</a></h5>
                </div>
                <div class="card-footer">
                    <div><a class="tag-link" href="{{ route("portfolio-detail", $portfoli->id) }}">  مشاهده جزییات</a></div>
                </div>
                </div>
            </div>
           @endforeach
    </div>
</div>
@endsection
