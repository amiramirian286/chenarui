@extends('layout.header')
@section('content')

@section('page_name')
    نتایج جستجو |
    {{$search}}
@endsection

    <x-breadcrumb title="جستجو" :category="['جستجو', ' نتیجه جست و جو '.$search]" />


    <section class="search-section">
        <div class="container-fluid-lg">
            <div class="row">
                <div class="col-xxl-6 col-xl-8 mx-auto">
                    <div class="title d-block text-center">
                        <h2>جستجو در خدمات</h2>
                        <span class="title-leaf">
                            <svg class="icon-width">
                                <use xlink:href="assets/svg/leaf.svg#leaf"></use>
                            </svg>
                        </span>
                    </div>

                    <div class="search-box">
                        <form method="GET" action="{{ route('search') }}">
                        @csrf
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="نام خدمت را تایپ کنید ..."
                                    name="search"
                                    aria-label="">
                                <button class="btn theme-bg-color text-white m-0" type="submit"
                                    id="button-addon1">بگرد</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-b-space shop-section">
        <div class="container-fluid-lg">
            <div class="row">
                
                <div class="col-xxl-12 col-lg-12 wow fadeInUp">
                    <div class="row g-sm-4 g-3 row-cols-xxl-4 row-cols-xl-3 row-cols-lg-2 row-cols-md-3 row-cols-2 product-list-section">

                        @foreach ($products as $product)
                            <x-product :product="$product"  :variety="$product->product_variety_details->first()" />
                        @endforeach
                                
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- <x-pagination :item="$products" /> --}}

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
