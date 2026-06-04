@extends('layout.header')
@section('page_name')
    ارتباط با ما | شرکت برنامه نویسی و طراحی سایت و اپلیکیشن چنار خیام
@endsection
@section('content')
    <x-breadcrumb title="تماس با ما" :category="['تماس با ما']" subtitle="ایده های خود را با ما در میان بگذارید" />
    <section class="container-fluid mb-5">
            <div class="row">
                <div class="col-md-4 col-sm-6 border-right py-2 border-bottom">
                    <div style="text-align: center;"><img src="{{ asset("assets/images/loc1.png") }}"/></div>
                    <h3 class="icon-box-title" style="font-size: 18px;text-align: center;">آدرس شعب</h3>
                    @foreach ($offices as $office )
                    
                        <a class="scroll-to icon-box text-center mx-auto box-shadow-none px-0" href="{{$office->link}}">
                            <p class="icon-box-text font-weight-medium">{{ $office->title }}: {{ $office->name }}</p>
                        </a>
                    @endforeach
                    
                </div>

                <div class="col-md-4 col-sm-6 border-right py-2 border-bottom">
                    <div style="text-align: center;"><img src="{{asset("assets/images/call1.png")}}" /></div>
                    <h3 class="icon-box-title" style="font-size: 18px;text-align: center;">با ما در تماس باشید </h3>
                    
                    @foreach ($phones as $phone )
                    
                        <a class="scroll-to icon-box text-center mx-auto box-shadow-none px-0" href="{{$phone->link}}">
                        <p class="icon-box-text font-weight-medium">{{ $phone->title }}: {{ $phone->name }}</p>
                    </a>
                    @endforeach
                </div>
 

                <div class="col-md-4 col-sm-6 border-right py-2 border-bottom">
                    <div style="text-align: center;"><img src="{{asset("assets/images/email1.png")}}" /></div>
                    <h3 class="icon-box-title" style="font-size: 18px;text-align: center;">با ما از طریق ایمیل در ارتباط باشید</h3>
                    @foreach ($emails as $email )
                    
                        <a class="scroll-to icon-box text-center mx-auto box-shadow-none px-0" href="{{$email->link}}">
                            <p class="icon-box-text font-weight-medium">{{$email->name}}</p>
                        </a>
                    @endforeach

                </div>

            </div>
    </section>
<section class="container mb-5 pb-3">
    <x-msg-handle/>

    <div class="wizard">
        <div class="wizard-body pt-3">
            <h2 class="h4 text-center text-primary">تماس با ما</h2>
            <p class="text-muted text-center">ما در اسرع وقت با شما تماس خواهیم گرفت</p>

            <form class="right-sidebar-box" method="post" action="{{ route('submit-contact-us') }}">
                @csrf

                {{-- Honeypot برای جلوگیری از ربات‌ها --}}
                <input type="text" name="robot_field" style="display:none">

                <div class="row">

                    {{-- نام --}}
                    <div class="col-md-6">
                        <div class="mb-md-4 mb-3 custom-form">
                            <label for="contact-name" class="form-label">نام</label>
                            <div class="custom-input">
                                <input
                                    type="text"
                                    class="form-control"
                                    id="contact-name"
                                    name="name"
                                    required
                                    placeholder="نام خود را وارد کنید"
                                    value="{{ old('name') }}"
                                    oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                        document.getElementById('invalids1').style.display='block';"
                                    oninput="setCustomValidity('')"
                                >
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <p id="invalids1" class="text-danger small d-none">تکمیل این فیلد ضروری می‌باشد.</p>
                        </div>
                    </div>
                    @error('name')
                        <div class="text-danger mb-2">{{ $message }}</div>
                    @enderror

                    {{-- موضوع --}}
                    <div class="col-md-6">
                        <div class="mb-md-4 mb-3 custom-form">
                            <label for="contact-subject" class="form-label">موضوع پیام</label>
                            <div class="custom-input">
                                <input
                                    type="text"
                                    class="form-control"
                                    id="contact-subject"
                                    name="subject"
                                    required
                                    placeholder="موضوع پیام خود را وارد کنید"
                                    value="{{ old('subject') }}"
                                    oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                        document.getElementById('invalids2').style.display='block';"
                                    oninput="setCustomValidity('')"
                                >
                            </div>
                            <p id="invalids2" class="text-danger small d-none">تکمیل این فیلد ضروری می‌باشد.</p>
                        </div>
                    </div>
                    @error('subject')
                        <div class="text-danger mb-2">{{ $message }}</div>
                    @enderror

                    {{-- ایمیل --}}
                    <div class="col-md-6">
                        <div class="mb-md-4 mb-3 custom-form">
                            <label for="contact-email" class="form-label">آدرس ایمیل</label>
                            <div class="custom-input">
                                <input
                                    type="email"
                                    class="form-control"
                                    id="contact-email"
                                    name="email"
                                    required
                                    placeholder="ایمیل خود را وارد کنید"
                                    value="{{ old('email') }}"
                                    oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                        document.getElementById('invalids3').style.display='block';"
                                    oninput="setCustomValidity('')"
                                >
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <p id="invalids3" class="text-danger small d-none">تکمیل این فیلد ضروری می‌باشد.</p>
                        </div>
                    </div>
                    @error('email')
                        <div class="text-danger mb-2">{{ $message }}</div>
                    @enderror

                    {{-- شماره تماس --}}
                    <div class="col-md-6">
                        <div class="mb-md-4 mb-3 custom-form">
                            <label for="contact-phone" class="form-label">شماره تماس</label>
                            <div class="custom-input">
                                <input
                                    type="tel"
                                    class="form-control"
                                    id="contact-phone"
                                    name="phone"
                                    required
                                    placeholder="شماره تماس خود را وارد کنید"
                                    maxlength="11"
                                    inputmode="numeric"
                                    pattern="[0-9]{11}"
                                    value="{{ old('phone') }}"
                                    oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                        document.getElementById('invalids4').style.display='block';"
                                    oninput="setCustomValidity('')"
                                >
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>
                            <p id="invalids4" class="text-danger small d-none">تکمیل این فیلد ضروری می‌باشد.</p>
                        </div>
                    </div>
                    @error('phone')
                        <div class="text-danger mb-2">{{ $message }}</div>
                    @enderror

                    {{-- پیام --}}
                    <div class="col-12">
                        <div class="mb-md-4 mb-3 custom-form">
                            <label for="contact-message" class="form-label">پیام شما</label>
                            <div class="custom-textarea">
                                <textarea
                                    class="form-control"
                                    id="contact-message"
                                    name="message"
                                    rows="6"
                                    required
                                    placeholder="پیام خود را تایپ کنید"
                                    oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                        document.getElementById('invalids5').style.display='block';"
                                    oninput="setCustomValidity('')"
                                >{{ old('message') }}</textarea>
                                <i class="fa-solid fa-message"></i>
                            </div>
                            <p id="invalids5" class="text-danger small d-none">تکمیل این فیلد ضروری می‌باشد.</p>
                        </div>
                    </div>
                    @error('message')
                        <div class="text-danger mb-2">{{ $message }}</div>
                    @enderror

                </div>

                <div class="d-flex justify-content-center">
                    <button class="btn btn-primary athover" type="submit">ارسال پیام</button>
                </div>
            </form>
        </div>
    </div>
</section>

    <h2 class="h4 text-center text-primary">لوکیشن شعبه مرکزی</h2>
    <section class="google-map" id="map" data-height="400" data-address="Tehran, Iran" data-zoom="10"
        data-disable-controls="false" data-scrollwheel="false" data-marker="img/map-marker.png"
        data-marker-title="We are here!"
        data-styles="[{&quot;featureType&quot;:&quot;landscape&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFBB00&quot;},{&quot;saturation&quot;:43.400000000000006},{&quot;lightness&quot;:37.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.highway&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFC200&quot;},{&quot;saturation&quot;:-61.8},{&quot;lightness&quot;:45.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.arterial&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:51.19999999999999},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.local&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:52},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;water&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#0078FF&quot;},{&quot;saturation&quot;:-13.200000000000003},{&quot;lightness&quot;:2.4000000000000057},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;poi&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#00FF6A&quot;},{&quot;saturation&quot;:-1.0989010989011234},{&quot;lightness&quot;:11.200000000000017},{&quot;gamma&quot;:1}]}]">
        <iframe title="map-iframe" src="https://neshan.org/maps/iframe/places/806e566b2d25a3b844ab6c1d4d303916#c35.814-51.482-15z-0p/35.814120800000005/51.4762738" width="600" height="450" allowFullScreen loading="lazy" ></iframe><br />
    </section>
    <br>
    <h2 class="h4 text-center text-primary" style="margin-top: 50px">لوکیشن شعبه سهروردی</h2>
    <section class="google-map" id="map" data-height="400" data-address="Tehran, Iran" data-zoom="10"
        data-disable-controls="false" data-scrollwheel="false" data-marker="img/map-marker.png"
        data-marker-title="We are here!"
        data-styles="[{&quot;featureType&quot;:&quot;landscape&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFBB00&quot;},{&quot;saturation&quot;:43.400000000000006},{&quot;lightness&quot;:37.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.highway&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFC200&quot;},{&quot;saturation&quot;:-61.8},{&quot;lightness&quot;:45.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.arterial&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:51.19999999999999},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.local&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:52},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;water&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#0078FF&quot;},{&quot;saturation&quot;:-13.200000000000003},{&quot;lightness&quot;:2.4000000000000057},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;poi&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#00FF6A&quot;},{&quot;saturation&quot;:-1.0989010989011234},{&quot;lightness&quot;:11.200000000000017},{&quot;gamma&quot;:1}]}]">
        <iframe title="map-iframe" src="https://neshan.org/maps/iframe/places/ff3e87d25ad1ac305d19ae911d29b01a#c35.733-51.444-15z-0p/35.73332709517297/51.439079458033255" width="600" height="450" allowFullScreen loading="lazy" ></iframe><br />
    </section>
@endsection
