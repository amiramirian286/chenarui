@extends('layout.header')
@section('page_name')
    حساب کاربری
@endsection
@section('content')
    <x-breadcrumb title="حساب کاربری" :category="['حساب کاربری']" />
    <section class="user-dashboard-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row">
                <x-user-sidebar />
                <div class="col-xxl-9 col-lg-8">
                    <button class="btn left-dashboard-show btn-animation btn-md fw-bold d-block mb-4 d-lg-none">نمایش
                        منو</button>
                    <div class="dashboard-right-sidebar">
                        <div class="tab-content" id="pills-tabContent">
                            <!-- User Dashboard -->
                            <div class="tab-pane fade show active" id="pills-dashboard" role="tabpanel"
                                aria-labelledby="pills-dashboard-tab">
                                <div class="dashboard-home">
                                    <div class="title">
                                        <h2>داشبورد</h2>
                                    </div>

                                    <div class="dashboard-user-name">
                                        <h6 class="text-content">سلام ، <b class="text-title">
                                                @if (Auth::user()->fname == 'کاربرعزیز '.$shop_name)
                                                    {{ Auth::user()->fname }}
                                                @else
                                                    {{ Auth::user()->fname }} عزیز
                                                @endif
                                            </b></h6>
                                        <p class="text-content">با {{ $shop_name }} ، اقلام مورد نیاز خود را به راحتی و
                                            با
                                            اطمینان کامل تهیه کرده و از تخفیفات ویژه و پیشنهادهای جذاب ما بهره‌مند شوید.</p>
                                    </div>

                                    <div class="total-box">
                                        <div class="row g-sm-4 g-3">
                                            <div class="col-xxl-4 col-lg-6 col-md-4 col-sm-6">
                                                <div class="totle-contain">
                                                    <img src="{{ asset('/assets/images/svg/order.svg') }}" class="img-1 blur-up lazyload"
                                                        alt="">
                                                    <div class="totle-detail">
                                                        <h5>تعداد سفارشات</h5>
                                                        <h3>{{ count(Auth::user()->orders) }}</h3>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xxl-4 col-lg-6 col-md-4 col-sm-6">
                                                <div class="totle-contain">
                                                    <img src="{{ asset('/assets/images/svg/pending.svg') }}" class="img-1 blur-up lazyload"
                                                        alt="">
                                                    <div class="totle-detail">
                                                        <h5>موجودی کیف پول</h5>
                                                        <h3>{{ number_format(Auth::user()->wallet) }}تومان</h3>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xxl-4 col-lg-6 col-md-4 col-sm-6">
                                                <div class="totle-contain">
                                                    <img src="{{ asset('assets/images/svg/wishlist.svg') }}" class="img-1 blur-up lazyload"
                                                        alt="">
                                                    <div class="totle-detail">
                                                        <h5>تعداد نظرات</h5>
                                                        <h3>{{ count(Auth::user()->reviews) }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <link rel="stylesheet" href="assetsNew/css/responsive.css">
                                    <link rel="stylesheet" href="assetsNew/css/style1_4.css">
                                    <script src="{{ asset('assetsNew/js/mega-menu.js') }}"></script>
                                </div>
                            </div>
                            <!-- User Dashboard -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
