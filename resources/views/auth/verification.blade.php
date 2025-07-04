@extends('layout.header')
@section('page_name')
    ورود
@endsection
@section('content')
    <x-breadcrumb title="ورود به حساب کاربری" :category="['ورود به حساب کاربری']" />
    <x-msg-handle />
    <!-- log in section start -->
    <section class="log-in-section background-image-2 section-b-space">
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
                                            placeholder="لطفا کد پیامک شده را وارد نمائید" pattern="[0-9]{5}"
                                            oninvalid="document.getElementById('invalids').style.display='block'; 
                                            setCustomValidity('تکمیل این فیلد ضروری است.')"
                                            required oninput="setCustomValidity('')">
                                        <label for="code">کد تایید</label>

                                        <p class="invalid" id="invalids">کد ورود 5 رقمی می‌باشد.</p>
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
    </section>
    <!-- log in section end -->
@endsection
