@extends('layout.header')

@section('page_name')
    {{ $product->fa_name }} |
    {{ $product->en_name }} |
@endsection
@section('meta')
    {!! $product->meta !!}
    <link rel="canonical" href="{{ config('app.url') }}/product/{{$product->id}}" />
    
@endsection


@section('content')


    @if ($product->categories->first())
        <x-breadcrumb :title="$product->product_categories->first()->category->title" :category="['فروشگاه', $product->fa_name]" />
    @else
        <x-breadcrumb :category="['فروشگاه', $product->fa_name]" />
    @endif

    <x-msg-handle />

    <section class="product-section">
        <div class="container-fluid-lg">
            <div class="row">
                <div class="col-xxl-9 col-xl-8 col-lg-7 wow fadeInUp">
                    <div class="row g-4">
                        <div class="col-xl-4 wow fadeInUp">
                            <div class="product-left-box">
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
                                                            class="img-fluid image_zoom_cls-1 blur-up lazyload"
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
                            </div>
                        </div>
                        <div class="col-xl-8 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="right-box-contain">
                                <h2 class="name" style="line-height:30px">{{ $product->fa_name }} </h2>
                                <h3 class="name" style="color: #747474">{{ $product->en_name }} </h3>
                                <p> {{ $product->brand->title }} </p>

                                <div class="price-rating">

                                    @foreach ($product->product_variety_details as $i => $variety)
                                        <h3 class="theme-color price price-container variety-{{ $variety->variety_detail_id }}"
                                            @if ($i != 0) style="display:none" @endif>
                                            @if (empty($variety->discounted_price))
                                                {{ number_format($variety->price) }} تومان
                                            @else
                                                {{ number_format($variety->discounted_price) }} تومان
                                                <del class="text-content"><?= number_format($variety->price) ?>تومان </del>
                                                @if ($variety->DiscountPercent() > 0)
                                                    <span class="offer" style="color:#ff9407">(
                                                        {{ $variety->DiscountPercent() }} % تخفیف)</span>
                                                @endif
                                            @endif
                                        </h3>
                                    @endforeach

                                    <div class="product-rating custom-rate">
                                        <ul class="rating">
                                            <li>
                                                <i data-feather="star"
                                                    @if ($product->avgRate() >= 1) class="fill" @endif></i>
                                            </li>
                                            <li>
                                                <i data-feather="star"
                                                    @if ($product->avgRate() >= 2) class="fill" @endif></i>
                                            </li>
                                            <li>
                                                <i data-feather="star"
                                                    @if ($product->avgRate() >= 3) class="fill" @endif></i>
                                            </li>
                                            <li>
                                                <i data-feather="star"
                                                    @if ($product->avgRate() >= 4) class="fill" @endif></i>
                                            </li>
                                            <li>
                                                <i data-feather="star"
                                                    @if ($product->avgRate() >= 5) class="fill" @endif></i>
                                            </li>
                                        </ul>
                                        <span class="review">{{ $product->reviews->count() }} نظر</span>
                                    </div>
                                </div>
                                <div class="procuct-contain">
                                    <pre style="text-align: right;">{!! $product->short_des !!}</pre>

                                    <p>تاریخ انقضا:
                                        {{ $product->expire_date }}
                                    </p>

                                    @if($product->document_path)
                                        <a href="{{ asset('storage/'.$product->document_path) }}">
                                            <i data-feather="download"   style="width: 10px;"></i>
                                            دانلود PDF توضیحات</a>
                                    @endif
                                </div>


                                
                                <div class="procuct-contain py-1">
                                    <div class="row">
                                        <div class="col-lg-6" style="display: flex;align-items: center;">
                                            <a href="{{ route('user.add-to-wishlist', $product->id) }}">
                                                <i data-feather="heart"></i>
                                                <span style="color: black !important;">افزودن به لیست علاقه مندی ها</span>
                                            </a>
                                        </div>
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
                                <div class="product-packege">
                                    <div class="product-title">
                                        <h4>{{ $product->variety->title }}</h4>
                                    </div>
                                    <ul class="select-packege">
                                        @foreach ($product->product_variety_details as $i => $variety_detail)
                                            <span id="stockLsbel"
                                                style="color: white;background: rgb(255, 44, 44);border-radius: 100%;padding: 5px;font-size: 12px;position: absolute;top: 5px;left: 5px;z-index: 1; visibility: hidden;
                                                 @if ($i == 0 && $variety_detail->stock == 0) visibility: visible; @endif">ناموجود</span>
                                            <li
                                                onclick="changeVariety_price({{ $variety_detail->variety_detail_id }} ,{{ $variety_detail->min }}  , {{ $variety_detail->max }} , {{ $variety_detail->stock }} )">
                                                <a href="#0" @if ($i == 0) class="active" @endif>
                                                    @if ($product->variety->have_color == '1')
                                                        <span
                                                            style="height: 35px;width: 35px;background-color: {{ $variety_detail->variety_detail->color_code }} ;border: solid 3px #e6e6e6;border-radius: 154px;"></span>
                                                    @endif
                                                    {{ $variety_detail->variety_detail->title }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <h4>
                                درباره محصول: 
                            </h4>
                            <div class="product-section-box">
                                <ul class="nav nav-tabs custom-nav" id="myTab" role="tablist">
                                    @foreach ($product->product_features as $k => $feature)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link @if ($k == 0) active @endif"
                                                id="description-tab-{{ $feature->id }}" data-bs-toggle="tab"
                                                data-bs-target="#description-{{ $feature->id }}" type="button"
                                                role="tab" aria-controls="description-{{ $feature->id }}"
                                                aria-selected="true">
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
                                    @foreach ($product->product_features as $k => $feature)
                                        <div class="tab-pane fade @if ($k == 0) show active @endif"
                                            id="description-{{ $feature->id }}" role="tabpanel"
                                            aria-labelledby="description-tab-{{ $feature->id }}">

                                            
                                            <div class="product-description @if($feature->type==5) product-descriptions @endif" style="overflow-x:auto">
                                                {{-- <pre> --}}
                                                    {!! $feature->des !!}
                                                {{-- </pre> --}}
                                            </div>
                                        </div>
                                    @endforeach


                                    <div class="tab-pane fade active show" id="review" role="tabpanel"
                                        aria-labelledby="review-tab" style="margin-top: 3rem;">
                                        <div class="review-box">
                                            <div class="row g-4">
                                                <div class="col-xl-6">
                                                    <div class="review-title">
                                                        <h4 class="fw-500">بازخورد</h4>
                                                    </div>
                                                    <div class="d-flex">
                                                        <div class="product-rating">
                                                            <ul class="rating">
                                                                <li>
                                                                    <i data-feather="star"
                                                                        @if ($product->avgRate() >= 1) class="fill" @endif></i>
                                                                </li>
                                                                <li>
                                                                    <i data-feather="star"
                                                                        @if ($product->avgRate() >= 2) class="fill" @endif></i>
                                                                </li>
                                                                <li>
                                                                    <i data-feather="star"
                                                                        @if ($product->avgRate() >= 3) class="fill" @endif></i>
                                                                </li>
                                                                <li>
                                                                    <i data-feather="star"
                                                                        @if ($product->avgRate() >= 4) class="fill" @endif></i>
                                                                </li>
                                                                <li>
                                                                    <i data-feather="star"
                                                                        @if ($product->avgRate() >= 5) class="fill" @endif></i>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <p class="ms-3">{{ $product->avgRate() }}</p>
                                                    </div>
                                                    <div class="rating-box">

                                                        <ul>
                                                            <li>
                                                                <div class="rating-list">
                                                                    <h5>5 ستاره</h5>
                                                                    <div class="progress">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="width: {{ $product->eachRate(5) }}%"
                                                                            aria-valuenow="100" aria-valuemin="0"
                                                                            aria-valuemax="100" aria-label="num 5">
                                                                            {{ $product->eachRate(5) }} %
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="rating-list">
                                                                    <h5>4 ستاره</h5>
                                                                    <div class="progress">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="width:  {{ $product->eachRate(4) }}%"
                                                                            aria-valuenow="100" aria-valuemin="0"
                                                                            aria-valuemax="100" aria-label="num 4">
                                                                            {{ $product->eachRate(4) }} %
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="rating-list">
                                                                    <h5>3 ستاره</h5>
                                                                    <div class="progress">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="width:  {{ $product->eachRate(3) }}%"
                                                                            aria-valuenow="100" aria-valuemin="0"
                                                                            aria-valuemax="100" aria-label="num 3">
                                                                            {{ $product->eachRate(3) }} %
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="rating-list">
                                                                    <h5>2 ستاره</h5>
                                                                    <div class="progress">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="width:  {{ $product->eachRate(2) }}%"
                                                                            aria-valuenow="100" aria-valuemin="0"
                                                                            aria-valuemax="100" aria-label="num 2">
                                                                            {{ $product->eachRate(2) }} %
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="rating-list">
                                                                    <h5>1 ستاره</h5>
                                                                    <div class="progress">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="width:  {{ $product->eachRate(1) }}%"
                                                                            aria-valuenow="100" aria-valuemin="0"
                                                                            aria-valuemax="100" aria-label="num 1">
                                                                            {{ $product->eachRate(1) }} %
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="review-title">
                                                        <h4 class="fw-500">افزودن بازخورد</h4>
                                                    </div>
                                                    <form action="{{ route('user.submit-review') }}" method="post"
                                                        id="Review">
                                                        @csrf
                                                        <input name="product_id" value="{{ $product->id }}"
                                                            type="hidden" />
                                                        <div class="row g-4">
                                                            <div class="col-md-12">
                                                                <div class="form-floating theme-form-floating">
                                                                    <input type="text" class="form-control"
                                                                        id="name" name="name" required
                                                                        oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.')"
                                                                        oninput="setCustomValidity('')">
                                                                    <label for="name">نام</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating theme-form-floating">
                                                                    <textarea class="form-control" name="cm" required id="Cm"
                                                                        oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.')" onva="setCustomValidity('')"
                                                                        placeholder="نظر خود را به اشتراک بگذارید" style="height: 150px"></textarea>
                                                                    <label>دیدگاه خود را تایپ کنید</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-8" style="display:flex">
                                                                <div class="rating">
                                                                    <input class="star_rate" type="radio"
                                                                        id="star5" name="rating" value="5" />
                                                                    <label class="star" for="star5"
                                                                        title="عالی"><i data-feather="star"
                                                                            class="fill"></i></label>
                                                                    <input class="star_rate" type="radio"
                                                                        id="star4" name="rating" value="4" />
                                                                    <label class="star" for="star4"
                                                                        title="خیلی خوب"><i data-feather="star"
                                                                            class="fill"></i></label>
                                                                    <input class="star_rate" type="radio"
                                                                        id="star3" name="rating" value="3" />
                                                                    <label class="star" for="star3"
                                                                        title="خوب"><i data-feather="star"
                                                                            class="fill"></i></label>
                                                                    <input class="star_rate" type="radio"
                                                                        id="star2" name="rating" value="2" />
                                                                    <label class="star" for="star2"
                                                                        title="بد"><i data-feather="star"
                                                                            class="fill"></i></label>
                                                                    <input class="star_rate" type="radio"
                                                                        id="star1" name="rating" value="1" />
                                                                    <label class="star" for="star1"
                                                                        title="خیلی بد"><i data-feather="star"
                                                                            class="fill"></i></label>
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <button type="button" onclick="rateCheck()"
                                                                    class="btn btn-warning"
                                                                    style="background: #fbc22d;padding: 5px 15px;font-size: 15px;">ثبت
                                                                    بازخورد
                                                                </button>
                                                            </div>
                                                            <script>
                                                                function rateCheck() {
                                                                    isAnyRadioChecked = false;
                                                                    $('.star_rate').each(function() {
                                                                        if ($(this).is(':checked')) {
                                                                            isAnyRadioChecked = true;
                                                                        }
                                                                    });
                                                                    if (!isAnyRadioChecked) {
                                                                        alert('لطفا تمامی مقادیر را وارد کرده و سپس نظر خود را ثبت کنید.');
                                                                    } else if ($('#name').val() && $('#Cm').val()) {
                                                                        $('#Review').submit();
                                                                    } else {
                                                                        alert('لطفا تمامی مقادیر را وارد کرده و سپس نظر خود را ثبت کنید.');
                                                                    }
                                                                }
                                                            </script>
                                                        </div>
                                                    </form>
                                                </div>
                                                @if ($product->accepted_reviews->count() > 0)
                                                    <div class="col-12">
                                                        <div class="review-title">
                                                            <h4 class="fw-500">دیدگاه مشتریان</h4>
                                                        </div>
                                                        <div class="review-people">
                                                            <ul class="review-list">
                                                                @foreach ($product->accepted_reviews as $review)
                                                                    <li>
                                                                        <div class="people-box">
                                                                            <div>
                                                                                <div class="people-image">
                                                                                    <img src="{{ asset('assets/images/vendor-page/user.avif') }}"
                                                                                        class="img-fluid blur-up lazyload"
                                                                                        alt="">
                                                                                </div>
                                                                            </div>
                                                                            <div class="people-comment">
                                                                                <a class="name">{{ $review->name }}</a>
                                                                                <div class="date-time">
                                                                                    <h6 class="text-content">
                                                                                        {{ \Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime($review->created_at)) }}
                                                                                    </h6>
                                                                                    <div class="product-rating">
                                                                                        <ul class="rating">
                                                                                            <li>
                                                                                                <i data-feather="star"
                                                                                                    @if ($review->rate >= 1) class="fill" @endif></i>
                                                                                            </li>
                                                                                            <li>
                                                                                                <i data-feather="star"
                                                                                                    @if ($review->rate >= 2) class="fill" @endif></i>
                                                                                            </li>
                                                                                            <li>
                                                                                                <i data-feather="star"
                                                                                                    @if ($review->rate >= 3) class="fill" @endif></i>
                                                                                            </li>
                                                                                            <li>
                                                                                                <i data-feather="star"
                                                                                                    @if ($review->rate >= 4) class="fill" @endif></i>
                                                                                            </li>
                                                                                            <li>
                                                                                                <i data-feather="star"
                                                                                                    @if ($review->rate >= 5) class="fill" @endif></i>
                                                                                            </li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="reply">
                                                                                    <p>{{ $review->cm }}</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @else
                                                    <p>
                                                        در حال حاضر دیدگاهی برای این محصول ثبت نشده است
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-lg-5 wow fadeInUp mt-2">
                    <div class="right-sidebar-box">
                        <div class="vendor-box">
                            <div class="paymnet-option">
                                <ul style="text-align: center;">
                                    <li>
                                        <img src="{{ asset('assets/images/product/1.webp') }}" class="blur-up lazyload"
                                            alt="">
                                    </li>
                                    <li>
                                        <img src="{{ asset('assets/images/product/2.webp') }}" class="blur-up lazyload"
                                            alt="">
                                    </li>
                                    <li>
                                        <img src="{{ asset('assets/images/product/3.webp') }}" class="blur-up lazyload"
                                            alt="">
                                    </li>
                                </ul>
                            </div>
                            <div class="vendor-list">
                                <ul>
                                    <li>
                                        <div class="address-contact">
                                            <img src="{{ asset('assets/images/CTA3.png') }}" height="20"
                                                style="height:20px" alt="gauarantee" />
                                            <h5>تضمین کیفیت :
                                                <span class="text-content mt-2" style="font-size: 13px;">
                                                    بررسی و کنترل نهایی توسط دکتر داروساز
                                                </span>
                                            </h5>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="address-contact">
                                            <img src="{{ asset('assets/images/CTA11.png') }}" height="20"
                                                style="height:20px" alt="originality" />
                                            <h5>اصالت کالا :
                                                <span class="text-content mt-2" style="font-size: 13px;">
                                                    دارای مجوز رسمی از سازمان غذا و دارو
                                                </span>
                                            </h5>
                                        </div>
                                    </li>
                                    <li style="width:100%">
                                        <div class="address-contact">
                                            <img src="{{ asset('assets/images/CTA12.png') }}" height="22"
                                                style="height:22px" alt="sending products" />
                                            <h5>ارسال کالا :
                                                <span class="text-content mt-2" style="font-size: 13px;">
                                                </span>
                                            </h5>
                                        </div>
                                    </li>
                                    <li style="margin-right: 26px; margin-top:-16px">
                                        <div class="address-contact">
                                            <h5>
                                                <span class="text-content mt-2" style="font-size: 13px;">
                                                    پوشش تمام نقاط تهران
                                                </span>
                                            </h5>
                                        </div>
                                    </li>
                                    <li style="margin-right: 26px; margin-top:-16px">
                                        <div class="address-contact">
                                            <h5>
                                                <span class="text-content mt-2" style="font-size: 13px;">
                                                    هزینه ارسال ثابت برای هر نقطه از تهران
                                                </span>
                                            </h5>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <hr>
                            <form action="{{ route('cart.update') }}" method="post" id="cart1">
                                @csrf
                                <input name="sub_variety_id"
                                    value="{{ $product->product_variety_details->first()->variety_detail_id }}"
                                    id="final_subVarId" type="hidden" />
                                <input name="product_id" value="{{ $product->id }}" id="" type="hidden" />

                                <div class="note-box product-packege"
                                    style="display: flex;flex-direction: column;align-items: center;">
                                    <div class="cart_qty qty-box product-qty m-0  mb-3">
                                        <div class="input-group ">
                                            <button type="button" class="qty-left-minus" data-type="minus"
                                                onclick="changePrices('-1')"
                                                id="minusBTN"
                                                @if ($product->product_variety_details->first()->min == 1) disabled @endif
                                                data-field="" aria-label="minus product">
                                                <i class="fa fa-minus" aria-hidden="true"></i>
                                            </button>
                                            <input class="form-control input-number qty-input" type="text"
                                                name="quantity" value="1" required
                                                min="{{ $product->product_variety_details->first()->min }}"
                                                max="{{ $product->product_variety_details->first()->max }}"
                                                id="pro_q">
                                            <button type="button" class="qty-right-plus" data-type="plus"
                                                onclick="changePrices('+1')"
                                                id="plusBTN"
                                                @if ($product->product_variety_details->first()->max == 1) disabled @endif
                                                data-field="" aria-label="plus buy">
                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button style="background:#ff9407 " type="button" name="cart"
                                        onclick="checkQ(1)" id="btncart1"
                                        class="btn btn-md cart-button text-black w-100">افزودن به سبد
                                        خرید</button>
                                </div>
                            </form>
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

        @if ($product->long_des)
            <div class="container-fluid-lg mt-5 aten col-lg-9 col-12 aten desc-contain">
                <div class="title aten ">
                    <h2>توضیحات</h2>
                </div><br>
                {{-- <pre> --}}
                    {!! $product->long_des !!}
                {{-- </pre> --}}
            </div>
        @endif


        @if ($product->tags->count() > 0)
            <div class="container-fluid-lg mt-5">
                <div class="title">
                    <h2>برچسب‌ها</h2>
                </div><br>
                @foreach ($product->tags as $tag)
                    <span style="border: solid 1px #5d6676; padding: 5px 15px; margin: 5px; border-radius: 5px;">
                        {{ $tag->title }}
                    </span>
                @endforeach
            </div>
        @endif
    </section>
    <script>
        function checkQ(x) {
            var min = $('#pro_q').attr('min');
            var max = $('#pro_q').attr('max');


            if (Number($('#pro_q').val()) < min) {
                alert(' حداقل میزان سفارش این محصول ' + min + ' می‌باشد ')
            } else
            if (Number($('#pro_q').val()) > max) {
                alert(' حداکثر میزان سفارش این محصول ' + max + ' می‌باشد ')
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
                alert(' حداقل میزان سفارش این محصول ' + min + ' می‌باشد ');
                $('#minusBTN').attr('disabled', true);
                $('#plusBTN').attr('disabled', false);
            } else
            if (q > max) {
                alert(' حداکثر میزان سفارش این محصول ' + max + ' می‌باشد ');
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

        .procuct-contain ul , .product-description ul{
            padding-right: 15px ;
        }
        .procuct-contain li , .product-description li{
            display: list-item;
        }
        .desc-contain ul , .product-description ul{
            padding-right: 15px ;
        }
        .desc-contain li , .product-description li{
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
        button:disabled{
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
        
        body, pre, li, ul, span, div{
             /*font-family: 'IRANSans' !important;*/
        }
        
        pre p{
               margin-bottom: 0 !important;
               text-indent: -0.05in !important;
            display: flex;
        }
        .product-descriptions table tr{
            background:none !important;
        }
        table{
            line-height: 0;
        }
        .product-section-box .custom-tab .tab-pane .product-description p:last-child{
                white-space: nowrap;
        }
        



    </style>

    
@endsection
