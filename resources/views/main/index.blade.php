@extends('layout.header')
@section('page_name')
    صفحه اصلی
@endsection
@section('content')
    <section class="p-2">
        <div class="">
            <div class="row"></div>
            <div class="col-12 px-0">
                <div class="banner-slider no-space shop-box ">
                    @foreach ($banners as $banner)
                        <div>
                            <img src="{{ asset('images/banner/'. $banner->image_path) }}" alt="بنر" class="mainBanner">
                            <img src="{{ asset('images/banner/'. $banner->mobile_path) }}" alt="بنر" class="phoneBanner">
                        </div>
                    @endforeach
                </div>
                <style>
                    .slick-prev:before,
                    .slick-next:before {
                        color: var(--theme-color) !important;
                    }
                </style>
            </div>
        </div>
        </div>
    </section>




    <section>
        <div class="container-fluid-lg">
            <div class="row">
                <div class="col-12">
                    <div class="title">
                        <h3 style="font-size: 25px; font-weight: bold; color: #404242;">دسته بندی‌ها</h3>
                    </div>
    
                    <div class="slider-7_1 no-space shop-box">
    
                        @foreach ($home_categories as $home_category)
                            <div style="height: 250px">
                                <a href="{{ route('shop.category', ['id' => $home_category->id]) }}"
                                   style="height: 100%; display: flex; flex-direction: column; justify-content: space-between; align-items: center;"
                                   class="category-box category-box-2"
                                   aria-label="{{ $home_category->title }}">
                                    
                                    <div style="height: 100%; width: 100%; display: flex; justify-content: center; align-items: center;">
                                        <img src="{{ asset('storage/' . $home_category->image_path) }}"
                                             class="mx-1 category-img"
                                             alt="دسته بندی محصولات">
                                    </div>
    
                                    <p class="mt-2 mb-0 text-center" style="font-size: 14px;">
                                        {!! Str::words($home_category->title, 10, ' ...') !!}
                                    </p>
                                </a>
                            </div>
                        @endforeach
    
                    </div>
    
                    <style>
                        .category-img {
                            height: 170px !important;
                            width: 170px !important;
                            object-fit: cover;
                            border-radius: 8px;
                        }
    
                        .slick-prev:before,
                        .slick-next:before {
                            color: var(--theme-color) !important;
                        }
    
                        .slider-7_1 .slick-track,
                        .category-slider .slick-track,
                        .product-box-slider-2 .slick-track {
                            display: flex;
                        }
                    </style>
                </div>
            </div>
        </div>
    </section>



    <section>
        <div class="container-fluid-lg">
            <div class="row g-3">
                <div class="col-xxl-12 col-xl-12 ">
                    <div class="row containerProduct">
                        <div class="col-xxl-10 col-xl-10">
                            <div class="proDiscount mb-2">
                                <h3 style="font-size: 25px; font-weight: bold; color: #404242;">تخفیفات ویژه</h3>
                            </div>
                            <div class="category-slider arrow" style="padding: 15px 33px 15px; margin-top: -10px;">
                                <div onclick="filterPro('all')">
                                    <div class="shop-category-box border-0 wow fadeIn"
                                        style="border-radius: 20px; background: #fbc22d; color: black; padding: 5px;">
                                        <div style="text-align: center; margin-top: 5px;">
                                            <h6 style="color: black;">همه</h6>
                                        </div>
                                    </div>
                                </div>
                                @if ($discounted_categories->count() > 0)
                                    @foreach ($discounted_categories as $category)
                                        <div onclick="filterPro('{{ $category->id }}')">
                                            <div class="shop-category-box border-0 wow fadeIn"
                                                style="border-radius: 20px; background: #fbc22d; color: black; padding: 5px;">
                                                <div style="text-align: center; margin-top: 5px;">
                                                    <h6 style="color: black;">{{ $category->title }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="product-box-slider-2 arrow slider" id="slickat">
                                @if ($discounted_products->count() > 0)
                                    @foreach ($discounted_products as $product)
                                        <div class="allcat @foreach($product->categories as $category) cat-{{ $category->id }} @endforeach">
                                                <x-product :product="$product" :variety="$product->cardVariety('discount')" />
                                        </div>
                                    @endforeach
                                @else
                                    <p>هیچ محصول تخفیف داری موجود نیست.</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-2 px-0 d-none d-xl-block">
                            <div class="ratio_125 section-t-space wow fadeIn mt-0 p-0" style="height:100%">
                                <a href="{{ url(config('app.url').'/index.php/shop?filter=true&discount=on&price=0%3B10000000') }}"
                                    aria-label="link for category">
                                    <div class="banner-contain-2 rounded hover-effect"
                                        style="background-size: cover !important; height:100%">
                                        <img width="400" height="560" src="{{ asset('images/banner/62.webp') }}"
                                            class="bg-img" alt="side banner">
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </section>

    <section class="section-lg-space">
        <div class="container-fluid-lg">
            <div class="about-us-title text-center">
                <h4 class="text-content" style="color: black !important;">تازه‌ها</h4>
                <h2 class="center">آخرین مطالب </h2>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="slider-5 ratio_87" >
                        @foreach ($blogs as $blog)
                            <x-blog :blog="$blog" />
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script>
            function filterPro(cat_id) {

                $(".slider").slick('slickUnfilter');
                if (cat_id != 'all') {
                    $(".slider").slick('slickFilter', '.cat-' + cat_id);
                }

            }
        </script>
    
    <style>
        .category-section-2 .category-slider .shop-category-box a::before {
            top: 0 !important;
        }

        .containerProduct {
            padding: 15px;
            background: #e2e2e238;
            border-radius: 15px;
            margin-top: 50px;
        }

        .product-box.product-box-bg {
            border-radius: 20px;
            box-shadow: 2px 2px 5px #0000001c;
            background: white;
        }

        .product-box .product-image {
            padding: 20px 0 !important;
        }

        .product-box .product-image img {
            border-radius: 20px !important;
        }

        .add-to-cart-box .btn-add-cart {
            background: #d8d8d85c;
        }

        .circle-2 {
            padding: 15px;
        }

        .title h2 {
            font-size: calc(25px + 6*((100vw - 320px) / 1600));
            font-family: "iranyekan", iransans !important;
            font-weight: bold;
        }

        .rounded {
            border-radius: 20px !important;
        }

        .category-section-2 .category-slider .shop-category-box a.circle-1::before {
            background-color: #f9f9f9;
        }


        .proDiscount {
            display: none;
        }

        .mainBanner,
        .phoneBanner {
            height: 50vh;
            object-fit: cover;
            width: 100%;
        }
        
        .phoneBanner {
            display: none !important;
            height: auto;
        }

        @media only screen and (max-width: 800px) {
            .phoneBanner {
                display: block !important;
            }

            .mainBanner {
                display: none !important;
            }
        }

        @media only screen and (max-width: 1199px) {
            .proDiscount {
                display: block;
            }

            .mainBanner {
                height: auto;
                object-fit: cover;
                width: 100%
            }
        }
    </style>

@endsection
