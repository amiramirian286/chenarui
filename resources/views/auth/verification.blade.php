@extends('layout.header')
@section('page_name')
    ورود
@endsection
@section('content')
    <x-breadcrumb title="ورود به حساب کاربری" :category="['ورود به حساب کاربری']" subtitle="احراز شماره موبایل کاربر" />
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
                            کد تأیید را وارد کنید.
                        </div>
                        <div class="input-box">
                            <form class="row g-4" method="post" action={{ route('user.verify') }}>
                                @csrf
                                <div class="col-12">
                                    <div class="form-floating theme-form-floating log-in-form">
                                        <input type="text" name="code" class="form-control" id="code"
                                            placeholder="لطفا کد پیامک شده را وارد نمائید" >
                                        <label for="code">کد تایید</label>

                                        <p class="invalid" id="invalids">کد ورود 5 رقمی می‌باشد.</p>
                                        <input type="text" name="robot_field" style="display:none">

                                    </div>
                                </div>



                                <div class="col-12">
                                    <button class="btn btn-animation w-100 justify-content-center login-btn"
                                        type="submit">ورود</button>
                                </div>
                            </form>

                            <div class="col-12">
                                <div class="forgot-box">
                                    <form method='POST' action="{{ route('user.auth') }}">
                                        @csrf
                                        <input type='hidden' name="phone" value="{{ Session::get('phone') }}"/>
                                        <Button type='submit' class="forgot-password" style="border: none;background:none; text-align:center;margin-top:15px">ارسال مجدد کد</a>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>  --}}
 <div class="container mb-3">
    <div class="row">

        <div class="col-md-6 pb-5">
            <h3 class="h4 pb-1">احراز شماره موبایل</h3>
            <p>کد ارسال شده به شماره موبایل خود را در این قسمت وارد کنید</p>

            <form class="needs-validation" novalidate method="post" action="{{ route('user.verify') }}">
                @csrf

                {{-- Honeypot برای ربات‌ها --}}
                <input type="text" name="robot_field" style="display:none">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="verify-code">کد تایید</label>
                            <input
                                class="form-control"
                                name="code"
                                type="text"
                                id="verify-code"
                                required
                                inputmode="numeric"
                                pattern="[0-9]{5}"
                                maxlength="5"
                                value="{{ old('code') }}"
                            >
                            <div class="invalid-feedback">لطفا کد تأیید دریافتی را وارد کنید</div>
                        </div>
                    </div>
                </div>

                <div class="text-left">
                    <button class="btn btn-primary" type="submit">ورود</button>
                </div>
            </form>

            {{-- ارسال مجدد کد --}}
            <div class="mt-3">
                <form method="POST" action="{{ route('user.auth') }}">
                    @csrf
                    <input type="hidden" name="phone" value="{{ Session::get('phone') }}">
                    <button type="submit" class="btn btn-link p-0" style="text-decoration:none">
                        ارسال مجدد کد
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

