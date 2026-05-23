@extends('layout.header')

@section('page_name')
    {{ $product->fa_name }} |
    {{ $product->en_name }} |
@endsection
@section('meta')
    {!! $product->meta !!}
    <link rel="canonical" href="{{ config('app.url') }}/product/{{ $product->id }}" />
@endsection


@section('content')


    @if ($product->categories->first())
        <x-breadcrumb :title="$product->product_categories->first()->category?->title" :category="['خدمات', $product->fa_name]" />
    @else
        <x-breadcrumb :category="['خدمات', $product->fa_name]" />
    @endif

    <x-msg-handle />

    <section class="product-section">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12 col-xl-12 col-lg-12 wow fadeInUp">
                    <div class="row g-4">
                        <div class="col-xl-6 wow fadeInUp">
                            {{-- <div class="product-left-box">
                                <div class="row g-2">
                                    <div class="col-12">
                                        <div class="product-main no-arrow">

                                            <div>
                                                <div class="slider-image">
                                                    <img src="{{ asset('storage/' . $product->image_path) }}" id="img-1"
                                                        data-zoom-image="{{ asset('storage/' . $product->image_path) }}"
                                                        class=" img-fluid image_zoom_cls-0 blur-up lazyload" alt="">
                                                </div>
                                            </div>

                                            @foreach ($product->galleries as $gallery)
                                                <div>
                                                    <div class="slider-image">
                                                        <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                                            data-zoom-image="{{ asset('storage/' . $gallery->image_path) }}"
                                                            class="img-fluid image_zoom_cls-{{$loop->iteration}} blur-up lazyload"
                                                            alt="">
                                                    </div>
                                                </div>
                                            @endforeach

                                            @if ($product->video_path)
                                                <div>
                                                    <div class="slider-image">
                                                        <video width="100%" height="400" controls>
                                                            <source src="{{ asset('storage/' . $product->video_path) }}"
                                                                type="video/mp4">
                                                        </video>
                                                    </div>
                                                </div>
                                            @endif

                                            <div>
                                                <div class="slider-image">
                                                    <img src="{{ asset('storage/' . $product->image_path) }}" id="img-1"
                                                        data-zoom-image="{{ asset('storage/' . $product->image_path) }}"
                                                        class=" img-fluid image_zoom_cls-0 blur-up lazyload" alt="">
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="left-slider-image left-slider no-arrow slick-top">
                                            <div>
                                                <div class="sidebar-image">
                                                    <img src="{{ asset('storage/' . $product->image_path) }}"
                                                        class="img-fluid blur-up lazyload" alt="">
                                                </div>
                                            </div>

                                            @foreach ($product->galleries as $gallery)
                                                <div>
                                                    <div class="sidebar-image">
                                                        <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                                            class="img-fluid blur-up lazyload" alt="">
                                                    </div>
                                                </div>
                                            @endforeach

                                            @if ($product->video_path)
                                                <div>
                                                    <div class="sidebar-image">
                                                        <img src="{{ asset('assets/images/video.png') }}"
                                                            class="img-fluid blur-up lazyload" alt="">
                                                    </div>
                                                </div>
                                            @endif

                                        </div>
                                    </div>

                                </div>
                            </div> --}}
                            <div class="card border overflow-hidden p-2" style="height: 100%;border: none !important">

                                <div class="col-md-12 overflow-hidden">
                                    <div class="card shadow" style="border: none">
                                        <style>
                                            #customize-mw {
                                                direction: ltr;
                                            }

                                            .tns-outer {
                                                width: 100%;
                                            }
                                        </style>
                                        <div class="rounded-3 filter-container" data-isotope='{"layoutMode": "masonry"}'>
                                            <div class="customize" id="customize">


                                                <div>
                                                    <a class="" data-glightbox data-gallery="gallery"
                                                        href="{{ asset('storage/' . $product->image_path) }}">
                                                        <img style="border-radius:0.5rem;object-fit:cover;width: 100%; aspect-ratio: 1;"
                                                            src="{{ asset('storage/' . $product->image_path) }}"
                                                            alt="" width="600" height="400">
                                                    </a>
                                                </div>
                                                @foreach ($product->galleries as $gallery)
                                                    <div>
                                                        <a class="" data-glightbox data-gallery="gallery"
                                                            href="{{ asset('storage/' . $gallery->image_path) }}">
                                                            <img style="border-radius:0.5rem;object-fit:cover;width: 100%; aspect-ratio: 1;"
                                                                src="{{ asset('storage/' . $gallery->image_path) }}"
                                                                alt="" width="600" height="400">
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="customize-tools">
                                                <ul class="thumbnails" id="customize-thumbnails"
                                                    style="padding-right: 0px;">
                                                    <li>
                                                        <img src="{{ asset('storage/' . $product->image_path) }}"
                                                            alt="" style="height:50px;width:50px;object-fit:cover"
                                                            width="600" height="400">
                                                    </li>
                                                    @foreach ($product->galleries as $gallery)
                                                        <li>
                                                            <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                                                alt=""
                                                                style="height:50px;width:50px;object-fit:cover"
                                                                width="600" height="400">
                                                        </li>
                                                    @endforeach

                                                </ul>
                                                <ul class="controls" id="customize-controls">
                                                    <li class="prev">
                                                        <i class="fas fa-chevron-left"></i>
                                                    </li>
                                                    <li class="next">
                                                        <i class="fas fa-chevron-right"></i>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <style>
                                            .controls li:hover {
                                                background: rgb(253 126 20) !important;
                                                color: #fff;
                                            }

                                            .customize-tools {
                                                position: relative;
                                                width: 100%;
                                            }

                                            .thumbnails {
                                                margin: 20px 0;
                                                text-align: center;
                                            }

                                            .thumbnails li {
                                                display: inline-block;
                                                cursor: pointer;
                                                /*border: 5px solid #fff;*/
                                            }

                                            .thumbnails .tns-nav-active {
                                                background: none;
                                                /*border-color: #000;*/
                                            }

                                            .thumbnails li {
                                                width: 50px;
                                            }

                                            .thumbnails img {
                                                vertical-align: bottom;
                                                height: auto;
                                                max-height: 50px;
                                                border-radius: 5px;
                                            }
                                        </style>
                                    </div>



                                </div>

                            </div>
                        </div>
                        <div class="col-xl-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="right-box-contain">
                                <div class="row">
                                    <div class="col-md-8">

                                        <h2 class="name" style="line-height:30px">{{ $product->fa_name }} </h2>
                                        <h3 class="name" style="color: #747474">{{ $product->en_name }} </h3>
                                    </div>

                                </div>

                                <div class="procuct-contain">
                                    @if ($product->document_path)
                                        <a href="{{ asset('storage/' . $product->document_path) }}">
                                            <i data-feather="download" style="width: 10px;"></i>
                                            دانلود PDF توضیحات</a>
                                    @endif
                                </div>



                                <div class="procuct-contain py-1">
                                    <div class="row">

                                        @if ($product->audio_path)
                                            <div class="col-lg-6">
                                                <audio controls>
                                                    <source src="horse.ogg" type="audio/ogg">
                                                    <source src="{{ asset('storage/' . $product->audio_path) }}"
                                                        type="audio/mpeg">
                                                    مرورگر شما از این فایل صوتی پشتیبانی نمیکند
                                                </audio>
                                            </div>
                                        @endif
                                    </div>
                                </div>


                                <form action="{{ route('cart.update') }}" method="post" id="cart1">
                                    @csrf
                                    <!-- Variations Selection -->
                                    @foreach ($product->product_varieties()->orderBy('sort', 'ASC')->get() as $product_variety)
                                        @php
                                            $variety = $product_variety->variety;
                                            $variety_id = $variety->id;
                                        @endphp
                                        <div class="mb-3">
                                            <p style="font-size: 16px; margin-top: 10px;">{{ $variety->title }}:</p>
                                            <div class="d-flex flex-wrap mt-1">
                                                @foreach ($product->product_variety_details()->whereHas('variety_detail', function ($q) use ($variety_id) {
                $q->where('variety_id', $variety_id);
            })->get() as $detail)
                                                    @php
                                                        $variety_detail = $detail->variety_detail;
                                                    @endphp
                                                    @if ($variety->has_color && $variety_detail->color_code)
                                                        <label class="variant-option me-2 mb-2"
                                                            style="border-radius: 16px;min-width: 5rem;height: 5rem;cursor:pointer; text-align: center; align-items:center; border:1px solid #ccc; padding:0;margin-left: 0.5rem;color: var(--dark);"
                                                            data-variety="{{ $variety->id }}"
                                                            data-detail="{{ $variety_detail->id }}">
                                                            <div>
                                                                <span
                                                                    style="border-top-right-radius: 16px;border-top-left-radius: 16px;display:inline-block; width:100%; height:2.5rem; background:{{ $variety_detail->color_code }}; margin-right:0;"></span>
                                                            </div>
                                                            <div style="padding-right: 7px;padding-left: 7px;">
                                                                <span>{{ $variety_detail->title }}</span>
                                                            </div>
                                                            <input type="radio" name="variety_{{ $variety->id }}"
                                                                value="{{ $detail->id }}" class="d-none">
                                                        </label>
                                                    @else
                                                        <label class="variant-option me-2 mb-2"
                                                            style="cursor:pointer; display:inline-flex; align-items:center; border:1px solid #ccc; padding:5px 10px; border-radius:5px;margin-left: 0.5rem;color: var(--dark);"
                                                            data-variety="{{ $variety->id }}"
                                                            data-detail="{{ $variety_detail->id }}">


                                                            <span>{{ $variety_detail->title }}</span>
                                                            <input type="radio" name="variety_{{ $variety->id }}"
                                                                value="{{ $detail->id }}" class="d-none">
                                                        </label>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach

                                    <!-- Quantity & Price -->
                                    @php
                                        $initialPrice =
                                            $product->product_variants->count() > 0
                                                ? $product->product_variants->first()->price
                                                : $product->base_price;
                                        $initialStock =
                                            $product->product_variants->count() > 0
                                                ? $product->product_variants->first()->stock
                                                : $product->base_stock;
                                        $initialMaxOrder =
                                            $product->product_variants->count() > 0
                                                ? $product->product_variants->first()->max_order
                                                : $product->base_max_order;
                                        $maxQty = min($initialStock, $initialMaxOrder);
                                    @endphp



                                </form>
                            </div>
                        </div>

                         

                        <div class="col-12">

                            <div class="product-section-box mt-0">
                                <ul class="nav nav-tabs custom-nav" id="myTab" role="tablist"
                                    style="background: #f1f1f1;width: fit-content;padding: 20px;border-radius: 8px;gap: 10px;">

                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                            data-bs-target="#description" type="button" role="tab"
                                            aria-controls="description" aria-selected="true">
                                            توضیحات
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="description-ta</li>b-long" data-bs-toggle="tab"
                                            data-bs-target="#description-long" type="button" role="tab"
                                            aria-controls="description-long" aria-selected="true">
                                            توضیحات تکمیلی
                                        </button>
                                    </li>


                                    @if ($product->video_path)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="video-tab" data-bs-toggle="tab"
                                                data-bs-target="#video" type="button" role="tab"
                                                aria-controls="video-tab" aria-selected="true">
                                                ویدیوی شناخت پارچه
                                            </button>
                                        </li>
                                    @endif

                                    @foreach ($product->product_features as $k => $feature)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link " id="description-tab-{{ $feature->id }}"
                                                data-bs-toggle="tab" data-bs-target="#description-{{ $feature->id }}"
                                                type="button" role="tab"
                                                aria-controls="description-{{ $feature->id }}" aria-selected="true">
                                                @if ($feature->type == 0)
                                                    مشخصات اختصاصی
                                                @elseif($feature->type == 1)
                                                    مشخصه‌ها
                                                @elseif($feature->type == 2)
                                                    روش مصرف
                                                @elseif($feature->type == 3)
                                                    شرایط نگهداری
                                                @elseif($feature->type == 4)
                                                    ترکیبات
                                                @elseif($feature->type == 5)
                                                    هشدار مصرف
                                                @elseif($feature->type == 6)
                                                    موارد مصرف
                                                @endif
                                            </button>
                                        </li>
                                    @endforeach

                                </ul>

                                <div class="tab-content custom-tab" id="myTabContent">
                                    <div class="tab-pane fade show active" id="description" role="tabpanel"
                                        aria-labelledby="description-tab">
                                        <div class="product-description product-descriptions">
                                            {!! $product->short_des !!}
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="description-long" role="tabpanel"
                                        aria-labelledby="description-tab-long">
                                        <div class="product-description product-descriptions">
                                            {!! $product->long_des !!}
                                        </div>
                                    </div>
                                    @foreach ($product->product_features as $k => $feature)
                                        <div class="tab-pane fade " id="description-{{ $feature->id }}" role="tabpanel"
                                            aria-labelledby="description-tab-{{ $feature->id }}">


                                            <div class="product-description @if ($feature->type == 5) product-descriptions @endif"
                                                style="overflow-x:auto">
                                                {{-- <pre> --}}
                                                {!! $feature->des !!}
                                                {{-- </pre> --}}
                                            </div>
                                        </div>
                                    @endforeach




                                    <div class="tab-pane fade" id="video" role="tabpanel"
                                        aria-labelledby="video-tab">


                                        <video width="100%" height="400" controls
                                            style="height: 400px;width: 400px;">
                                            <source src="{{ asset('storage/' . $product->video_path) }}"
                                                type="video/mp4">
                                        </video>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="product-list-section section-b-space">
        @if ($product->review)
            <div class="container-fluid-lg">
                <div class="title">
                    <h2>نقد و بررسی</h2>
                </div><br>
                {!! $product->review !!}
            </div>
        @endif




        @if ($product->tags->count() > 0)
            <div class="container-fluid-lg mt-5">
                <div class="title">
                    <h2>برچسب‌ها</h2>
                </div><br>
                @foreach ($product->tags as $tag)
                    <span style="border: solid 1px #5d6676; padding: 5px 15px; margin: 5px; border-radius: 5px;">
                        {{ $tag?->title }}
                    </span>
                @endforeach
            </div>
        @endif
    </section>

    @if ($related_products->count() > 0)
        <section style="padding-bottom: 40px;padding-top: 40px;">
            <div class="container"
                style="background: #bb770f;padding-bottom: 30px;padding-top: 30px;padding-inline: 44px;border-radius: 10px;">
                <h3 class="text-white text-center" style="padding-bottom: 40px;font-weight: 700;">خدمات مرتبط</h3>
                <div class="row g-3">
                    <div class="col-xxl-12 col-xl-12 ">
                        <div class="row containerProduct">
                            <div class="col-xxl-12 col-xl-12">

                                <div class="product-box-slider-2 arrow slider" id="slickat" style="direction: rtl;">
                                    @if ($related_products->count() > 0)
                                        @foreach ($related_products as $product)
                                            <div
                                                class="allcat @foreach ($product->categories as $category) cat-{{ $category->id }} @endforeach">
                                                <x-product :product="$product" :variety="$product->cardVariety('low')" />
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <script>
        function checkQ(x) {
            var min = $('#pro_q').attr('min');
            var max = $('#pro_q').attr('max');


            if (Number($('#pro_q').val()) < min) {
                // alert(' حداقل میزان سفارش این خدمت ' + min + ' می‌باشد ')
            } else
            if (Number($('#pro_q').val()) > max) {
                alert(' حداکثر میزان سفارش این خدمت ' + max + ' می‌باشد ')
            } else {
                $('#btncart' + x).attr('type', 'submit')
                $('#cart' + x).submit();
            }
        }

        function changeVariety_price(varId, min, max, stock) {
            if (stock == 0) {
                $('#stockLsbel').css('visibility', 'visible');
            } else {
                $('#stockLsbel').css('visibility', 'hidden');
            }
            $('.price-container').hide();
            $('.variety-' + varId).show();
            $('#final_subVarId').val(varId);
            $('#final_subVarId2').val(varId);

            $('#pro_q').attr('min', min)
            $('#pro_q').attr('max', max)
        }

        function changePrices(t) {

            const q = Number($('#pro_q').val()) + Number(t) * 2;
            var min = $('#pro_q').attr('min');
            var max = $('#pro_q').attr('max');


            if (q < min) {
                // alert(' حداقل میزان سفارش این خدمت ' + min + ' می‌باشد ');
                $('#minusBTN').attr('disabled', true);
                $('#plusBTN').attr('disabled', false);
            } else
            if (q > max) {
                alert(' حداکثر میزان سفارش این خدمت ' + max + ' می‌باشد ');
                $('#plusBTN').attr('disabled', true);
                $('#minusBTN').attr('disabled', false);
            }
            // else{

            if (q <= max && q >= min) {
                $('#minusBTN').attr('disabled', false);
                $('#plusBTN').attr('disabled', false);
            }


        }
    </script>

    <style>
        .procuct-contain ul,
        .product-description ul {
            padding-right: 15px;
        }

        .procuct-contain li,
        .product-description li {
            display: list-item;
        }

        .desc-contain ul,
        .product-description ul {
            padding-right: 15px;
        }

        .desc-contain li,
        .product-description li {
            display: list-item;
        }



        .tab-content p {
            font-family: inherit !important;
            /*direction: rtl;*/
            text-align: right;
            white-space: pre-wrap;
        }

        table {
            direction: rtl !important;
        }

        table tr {
            direction: ltr !important;
        }

        figure {
            margin: 0 !important;
        }

        pre {
            unicode-bidi: embed;
            direction: rtl;
            font-family: "iranyekan", iransans !important;
            white-space: break-spaces;
        }

        button:disabled {
            background: #dddddd !important;
        }
    </style>
    <style>
        table tr:nth-child(even) {
            background: #f6efdd
        }

        table tr:nth-child(odd) {
            background: #fff
        }

        table {
            border: none;
            width: 100% !important;
            direction: ltr;
            text-align: right;
        }

        table tr td {
            padding: 12px;
        }

        td {
            font-size: 13px;
        }


        .rating {
            margin-top: 0px;
            border: none;
            float: left;
        }

        .rating>label {
            color: #90A0A3;
            float: right;
        }

        .rating>label:before {
            margin: 5px;
            font-size: 2em;
            /*font-family: FontAwesome;*/
            /*content: "\f005";*/
            display: inline-block;
        }

        .rating>input {
            display: none;
        }

        .rating>input:checked~label,
        .rating:not(:checked)>label:hover,
        .rating:not(:checked)>label:hover~label {
            color: #F79426;
        }

        .rating>input:checked+label:hover,
        .rating>input:checked~label:hover,
        .rating>label:hover~input:checked~label,
        .rating>input:checked~label:hover~label {
            color: #FECE31;
        }

        .aten h2 {
            direction: rtl;
            font-size: 26px !important;
            line-height: inherit !important;
        }

        .aten h3 {
            direction: rtl;
            font-size: 22px !important;
            line-height: inherit !important;
        }

        .aten p {
            direction: rtl;
            text-align: justify;
        }

        .aten p img {
            height: auto !important;
            width: 100% !important;
            border-radius: 12px !important;
        }

        .aten span {
            direction: rtl;
            text-align: justify !important;

        }

        .aten li {
            direction: rtl;
            text-align: justify !important;
            max-width: 100% !important;


        }

        .aten ul {
            direction: rtl;
            text-align: justify !important;

        }

        .aten img {
            height: auto !important;
            width: 100% !important;
            border-radius: 12px !important;
        }

        .aten a {
            color: black !important;
            font-weight: bolder !important;
        }

        body,
        pre,
        li,
        ul,
        span,
        div {
            /*font-family: 'IRANSans' !important;*/
        }

        pre p {
            margin-bottom: 0 !important;
            text-indent: -0.05in !important;
            display: flex;
        }

        .product-descriptions table tr {
            background: none !important;
        }

        table {
            line-height: 0;
        }

        .product-section-box .custom-tab .tab-pane .product-description p:last-child {
            /* white-space: nowrap; */
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var slider = tns({
                container: "#customize",
                items: 1,
                slideBy: "page",
                autoplay: true,
                controlsContainer: "#customize-controls",
                navContainer: "#customize-thumbnails",
                navAsThumbnails: true,
                autoplayButtonOutput: false,
                loop: true,
            });

            // Glightbox فعال‌سازی
            const lightbox = GLightbox({
                selector: '[data-glightbox]'
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var slider = tns({
                container: "#customize1",
                items: 1,
                slideBy: "page",
                autoplay: true,
                controlsContainer: "#customize-controls1",
                navContainer: "#customize-thumbnails1",
                navAsThumbnails: true,
                autoplayButtonOutput: false,
                loop: true,
            });

            // Glightbox فعال‌سازی
            const lightbox = GLightbox({
                selector: '[data-glightbox]'
            });
        });
    </script>
    <script>
        document.querySelectorAll('.variant-option').forEach(label => {
            label.addEventListener('click', function(e) {
                const varietyId = this.dataset.variety;
                // uncheck all radios in this variety
                document.querySelectorAll('input[name="variety_' + varietyId + '"]').forEach(r => r
                    .checked = false);
                // check the clicked one
                this.querySelector('input').checked = true;

                // highlight selection
                document.querySelectorAll('.variant-option[data-variety="' + varietyId + '"]').forEach(l =>
                    l.style.borderColor = '#ccc');
                this.style.borderColor = 'var(--primary)';

                updatePrice();
            });
        });

        function updatePrice() {
            const productId = document.querySelector('input[name="product_id"]').value;
            const varieties = {};

            // Collect selected details for each variety
            document.querySelectorAll('[name^="variety_"]').forEach(radio => {
                if (radio.checked) {
                    const varietyId = radio.name.replace('variety_', '');
                    varieties[varietyId] = radio.value;
                }
            });

            // Check if all variety groups have a selection
            const totalGroups = document.querySelectorAll('.variant-option[data-variety]').length ?
                new Set([...document.querySelectorAll('.variant-option[data-variety]')].map(el => el.dataset.variety))
                .size :
                0;

            if (Object.keys(varieties).length < totalGroups) {
                document.getElementById('final_price').innerHTML = '';
                document.querySelector('.add-to-cart-btn').disabled = true;
                return;
            }


            // Send AJAX request
            fetch("{{ route('get_variant') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        details: Object.values(varieties)
                    })
                })
                .then(res => res.json())
                .then(data => {
                    const priceEl = document.getElementById('final_price');
                    const addBtn = document.querySelector('.add-to-cart-btn');
                    const qtyInput = document.getElementById('pro_q');

                    if (!data.available) {
                        priceEl.innerHTML = 'ناموجود';
                        addBtn.disabled = true;
                        qtyInput.max = 0;
                        qtyInput.value = 0;
                        $('#minusBTN').attr('disabled', true);
                        $('#plusBTN').attr('disabled', true);
                        return;
                    }

                    if (data.old_price) {
                        priceEl.innerHTML =
                            `<h3 class="theme-color price price-container">${data.price_formatted} تومان</h3>
                <span style="text-decoration: line-through; color: #888; margin-left:8px;display: block;font-size:14px;">${data.old_price} تومان</span>`;
                    } else {
                        priceEl.innerHTML =
                            `<h3 class="theme-color price price-container">${data.price_formatted} تومان</h3>`;
                    }

                    // priceEl.innerHTML = data.price_formatted + ' تومان';
                    addBtn.disabled = false;
                    qtyInput.max = data.computed_max_qty;
                    qtyInput.closest('.product-counter-inner').dataset.max = data.computed_max_qty;
                    if (Number(qtyInput.value) > Number(qtyInput.max)) {
                        console.log('value:', qtyInput.value, 'max:', qtyInput.max)
                        qtyInput.value = qtyInput.max;
                        $('#minusBTN').attr('disabled', false);
                        $('#plusBTN').attr('disabled', true);
                    } else {
                        $('#plusBTN').attr('disabled', false);
                    }
                })
                .catch(err => console.error(err));
        }
    </script>
@endsection
