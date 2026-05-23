@extends('layout.header')

@section('page_name')
    {{ $product->title }}
@endsection
@section('meta')
    {!! $product->meta !!}
    <link rel="canonical" href="{{ config('app.url') }}/product/{{ $product->id }}" />
@endsection


@section('content')
    <x-breadcrumb :title="$product->title" :category="['فروشگاه سایت آماده', $product->title]" subtitle="سایت های آماده در فروشگاه چنار خیام" />
    <x-msg-handle />
    <div class="container pb-5">
        <div class="row mb-3">
            <div class="col-md-4 col-sm-6"><a class="gallery-item mb-30" href="{{ asset('storage/' . $product->image_path) }}"
                    data-fancybox="sideGallery" data-options="{&quot;caption&quot;: &quot;Gallery Image Caption&quot;}"><img
                        src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" /></a></div>
            @foreach ($product->galleries as $gallery)
                <div class="col-md-4 col-sm-6"><a class="gallery-item mb-30"
                        href="{{ asset('storage/' . $gallery->image_path) }}" data-fancybox="sideGallery"
                        data-options="{&quot;caption&quot;: &quot;Gallery Image Caption&quot;}"><img
                            src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $product->title }}" /></a></div>
            @endforeach
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="widget">
                    <h2 class="widget-title">نوع وبسایت: </h2>
                    <ul class="list-unstyled mb-0">
                        <li><span class="text-muted">نام:</span><span class="font-weight-medium">
                                {{ $product->title }}</span></li>

                        <li><span class="text-muted">دسته بندی:</span><span class="font-weight-medium">
                                {{ $product->category?->title }}</span></li>

                        <li><span class="text-muted"> قیمت:</span><a class="navi-link font-weight-medium" href="#">
                                {{ number_format($product->price) }} تومان</a></li>
                    </ul>
                </div>
                <div class="widget">
                    <h2 class="widget-title">توضیحات کوتاه:</h2>
                    <p class="text-muted mb-0"> {!! $product->short_des !!}</p>
                </div>

                <div class="widget">

                    <h2 class="widget-title"> مراحل خرید </h2>
                    {!! $product->steps_des !!}
                    <a class="btn btn-style-5 btn-primary text-white" href="{{ route("web.web_order_checkout", ['id'=>$product->id]) }}" >تکمیل خرید و ثبت سفارش </a>
                </div>

            </div>
            <div class="col-lg-8">
            <div class="widget">
              <h2 class="widget-title" >توضیحات</h2>
              <p class="text-muted" style=" font-family: 'MyFont';" >{!! $product->des !!}</p>
            </div>
          </div>
        </div>
    </div>
@endsection
