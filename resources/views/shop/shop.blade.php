@extends('layout.header')
@section('content')
@section('page_name')
    {{ $shop_name }} |
    
    فروشگاه
@endsection

    <x-breadcrumb title="فروشگاه" :category="['فروشگاه', $category->title ?? '']" />

    <x-msg-handle />
 
    @if ($categories->count() > 0)
        <section class="wow fadeInUp">
            <div class="container-fluid-lg">
                <div class="row">
                    <div class="col-12">
                        <div class="slider-7_1 no-space shop-box ">

                            @foreach ($categories as $category)
                                <div>
                                    <div class="shop-category-box">
                                        <a href="{{ route('shop.category', ['id' => $category->id]) }}">
                                            <div class="shop-category-image">
                                                <img src="{{ asset('storage/' . $category->image_path) }}" width="52"
                                                    height="52" class="blur-up lazyload"alt="">
                                            </div>
                                            <div class="category-box-name">
                                                <h6>{{ $category->title }}</h6>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    <section class="section-b-space shop-section">
        <div class="container-fluid-lg">
            <div class="row">
                <div class="col-xxl-3 col-lg-4 wow fadeInUp">
                    <div class="left-box">
                        <x-shop-sidebar-filter :categories="$categories"  />
                    </div>
                </div>
                <div class="col-xxl-9 col-lg-8 wow fadeInUp">
                    <div class="show-button">
                        <div class="filter-button-group mt-0">
                            <div class="filter-button d-inline-block d-lg-none">
                                <a><i class="fa-solid fa-filter"></i> منوی فیلتر</a>
                            </div>
                        </div>
                        
                        <x-shop-top-filter :category="$category"  />
                       
                    </div>
                    @if ($products->count() > 0)
                        <div
                            class="row g-sm-4 g-3 row-cols-xxl-4 row-cols-xl-3 row-cols-lg-2 row-cols-md-3 row-cols-2 product-list-section">

                            @foreach ($products as $product)

                                @switch(request()->get('sort'))
                                    @case('low')
                                        {{-- ارزان‌ترین --}}
                                        <x-product :product="$product"  :variety="$product->cardVariety('low')" />
                                        @break
                                    @case('high')
                                        {{-- گران‌ترین --}}
                                        <x-product :product="$product"  :variety="$product->cardVariety('high')" />
                                        @break
                                    @case('off')
                                        {{-- بیشترین تخفیف --}}
                                        <x-product :product="$product"  :variety="$product->cardVariety('discount')" />
                                        @break
                                    @default
                                        <x-product :product="$product"  :variety="$product->product_variety_details->first()" />
                                        
                                        
                                @endswitch
                       

                            @endforeach
                        </div>
                    @endif
                </div>
                <x-pagination :item="$products" />
                {{-- {{ $products->links() }} --}}
            </div>
        </div>
    </section>


    <style>
        .delivery-list p {
            text-align: justify;
        }


        .slick-prev:before,
        .slick-next:before {
            color: var(--theme-color) !important;
        }
    </style>
@endsection
