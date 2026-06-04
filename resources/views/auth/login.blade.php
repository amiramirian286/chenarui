@extends('layout.header')
@section('page_name')
    ورود
@endsection
@section('content')
    <x-breadcrumb title="ورود به حساب کاربری" :category="['ورود به حساب کاربری']" subtitle="ورود به حساب کاربری شرکت چنارخیام" />
    <x-msg-handle />

    {{-- <section class="log-in-section background-image-2 section-b-space">
        <div class="container-fluid-lg w-100">
            <div class="row">
                <div class="col-xxl-6 col-xl-5 col-lg-6 d-lg-block d-none ms-auto">
                    <div class="image-contain">
                        <img src="{{ asset('assets/images/inner-page/log-in.png') }}" class="img-fluid" alt=""
                            style="max-height: 50vh; ">
                    </div>
                </div>

                <div class="col-xxl-4 col-xl-5 col-lg-6 me-auto">
                    <div class="log-in-box">
                        <div class="log-in-title">
                            <h4>به {{ $shop_name }} خوش آمدید</h4>
                        </div>

                        <div class="input-box">
                            <form class="row g-4" method="post" action={{ route('user.auth') }}>
                                @csrf
                                <div class="col-12">
                                    <div class="form-floating theme-form-floating log-in-form">
                                        <input type="text" name="phone" class="form-control" id="phone"
                                            placeholder="شماره تلفن همراه خود را وارد نمائید" 
                                            >
                                        <label for="phone">شماره تلفن همراه</label>

                                        <p class="invalid" id="invalids">وارد کردن شماره تلفن همراه بصورت 11 رقم اجباری است.</p>
                                        <input type="text" name="robot_field" style="display:none">

                                    </div>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-animation w-100 justify-content-center login-btn"
                                        type="submit">ارسال کد</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

 <div class="container mb-3">
    <div class="row">
        <div class="col-md-6 pb-5">
            <h3 class="h4 pb-1">ورود / ثبت نام</h3>
            <p>تنها با وارد کردن شماره موبایل 11 رقمی خود با ارقام انگلیسی، وارد پنل کاربری خود شوید</p>

            <form class="needs-validation" novalidate method="post" action="{{ route('user.auth') }}">
                @csrf

                {{-- Honeypot برای ربات‌ها --}}
                <input type="text" name="robot_field" style="display:none">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="reg-fn">شماره موبایل</label>
                            <input
                                class="form-control"
                                name="phone"
                                type="text"
                                id="reg-fn"
                                required
                                inputmode="numeric"
                                pattern="[0-9]{11}"
                                value="{{ old('phone') }}"
                            >
                            <div class="invalid-feedback">لطفا شماره موبایل خود را وارد کنید</div>
                        </div>
                    </div>
                </div>

                <div class="text-left">
                    <button class="btn btn-primary" type="submit">ارسال کد</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

