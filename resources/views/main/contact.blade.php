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
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-md-4 mb-3 custom-form">
                                    <label for="exampleFormControlInput" class="form-label">نام</label>
                                    <div class="custom-input">
                                        <input type="text" class="form-control" id="exampleFormControlInput"
                                            oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                            document.getElementById('invalids1').style.display='block';"
                                            oninput="setCustomValidity('')"
                                            placeholder="نام خود را وارد کنید" required name="name">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                        <p id="invalids1" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">تکمیل این فیلد ضروری می‌باشد.</p>
                                </div>
                            </div>
                            @error('name')
                                <div class="text-danger mb-2"> {{ $message }} </div>
                            @enderror
                            <div class="col-md-6">
                                <div class="mb-md-4 mb-3 custom-form">
                                    <label for="exampleFormControlInput1" class="form-label">موضوع پیام</label>
                                    <div class="custom-input">
                                        <input type="text" class="form-control" 
                                            oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                            document.getElementById('invalids2').style.display='block';"
                                            oninput="setCustomValidity('')"
                                            id="exampleFormControlInput1"
                                            placeholder="موضوع پیام خود را وارد کنید" required name="subject">
                                        
                                    </div>
                                     <p id="invalids2" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">تکمیل این فیلد ضروری می‌باشد.</p>
                                </div>
                            </div>
                            @error('subject')
                                <div class="text-danger mb-2"> {{ $message }} </div>
                            @enderror
                            <div class="col-xxl-12 col-md-6">
                                <div class="mb-md-4 mb-3 custom-form">
                                    <label for="exampleFormControlInput2" class="form-label">آدرس ایمیل</label>
                                    <div class="custom-input">
                                        <input type="email" class="form-control" id="exampleFormControlInput2"
                                            oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                            document.getElementById('invalids3').style.display='block';"
                                            oninput="setCustomValidity('')"
                                            placeholder="ایمیل خود را وارد کنید" required name="email">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                     <p id="invalids3" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">تکمیل این فیلد ضروری می‌باشد.</p>
                                </div>
                            </div>
                            @error('email')
                                <div class="text-danger mb-2"> {{ $message }} </div>
                            @enderror
                            <div class="col-xxl-12 col-md-6">
                                <div class="mb-md-4 mb-3 custom-form">
                                    <label for="exampleFormControlInput3" class="form-label">شماره تماس</label>
                                    <div class="custom-input">
                                        <input type="tel" class="form-control" id="exampleFormControlInput3"
                                            oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                            document.getElementById('invalids4').style.display='block';"
                                            oninput="setCustomValidity('')"
                                            placeholder="شماره تماس خود را وارد کنید" maxlength="11"
                                            oninput="javascript: if (this.value.length > this.maxLength) this.value =
                                            this.value.slice(0, this.maxLength);"
                                            required name="phone">
                                        <i class="fa-solid fa-mobile-screen-button"></i>
                                    </div>
                                     <p id="invalids4" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">تکمیل این فیلد ضروری می‌باشد.</p>
                                </div>
                            </div>
                            @error('phone')
                                <div class="text-danger mb-2"> {{ $message }} </div>
                            @enderror
                            <div class="col-12">
                                <div class="mb-md-4 mb-3 custom-form">
                                    <label for="exampleFormControlTextarea" class="form-label">پیام شما</label>
                                    <div class="custom-textarea">
                                        <textarea class="form-control" id="exampleFormControlTextarea" 
                                            oninvalid="setCustomValidity('تکمیل این فیلد ضروری است.'); 
                                            document.getElementById('invalids5').style.display='block';"
                                            oninput="setCustomValidity('')"
                                            placeholder="پیام خود را تایپ کنید" rows="6"
                                            required name="message"></textarea>
                                        <i class="fa-solid fa-message"></i>
                                    </div>
                                     <p id="invalids5" style="color: #ff3939;display: none;margin-top: 7px; font-size:12px">تکمیل این فیلد ضروری می‌باشد.</p>
                                </div>
                            </div>
                            @error('message')
                                <div class="text-danger mb-2"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div style="align-items: center;display: flex;justify-content: center;">
                            <button class="btn btn-primary athover" type="submit" style="">ارسال پیام</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    <h2 class="h4 text-center" style="color: #d44215;">لوکیشن شعبه مرکزی</h2>
    <section class="google-map" id="map" data-height="400" data-address="Tehran, Iran" data-zoom="10"
        data-disable-controls="false" data-scrollwheel="false" data-marker="img/map-marker.png"
        data-marker-title="We are here!"
        data-styles="[{&quot;featureType&quot;:&quot;landscape&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFBB00&quot;},{&quot;saturation&quot;:43.400000000000006},{&quot;lightness&quot;:37.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.highway&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFC200&quot;},{&quot;saturation&quot;:-61.8},{&quot;lightness&quot;:45.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.arterial&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:51.19999999999999},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.local&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:52},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;water&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#0078FF&quot;},{&quot;saturation&quot;:-13.200000000000003},{&quot;lightness&quot;:2.4000000000000057},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;poi&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#00FF6A&quot;},{&quot;saturation&quot;:-1.0989010989011234},{&quot;lightness&quot;:11.200000000000017},{&quot;gamma&quot;:1}]}]">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d4236.444054527239!2d51.47403121516405!3d35.81351546154458!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3f8e05d1c2ef04eb%3A0x6db909e43beefed7!2z2LTYsdqp2Kog2KjYsdmG2KfZhdmHINmG2YjbjNiz24wg2obZhtin2LEg2K7bjNin2YU!5e0!3m2!1sen!2s!4v1701754215122!5m2!1sen!2s"
            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe><br />
    </section>
    <br>
    <h2 class="h4 text-center" style="color: #d44215;">لوکیشن شعبه سهروردی</h2>
    <section class="google-map" id="map" data-height="400" data-address="Tehran, Iran" data-zoom="10"
        data-disable-controls="false" data-scrollwheel="false" data-marker="img/map-marker.png"
        data-marker-title="We are here!"
        data-styles="[{&quot;featureType&quot;:&quot;landscape&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFBB00&quot;},{&quot;saturation&quot;:43.400000000000006},{&quot;lightness&quot;:37.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.highway&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FFC200&quot;},{&quot;saturation&quot;:-61.8},{&quot;lightness&quot;:45.599999999999994},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.arterial&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:51.19999999999999},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;road.local&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#FF0300&quot;},{&quot;saturation&quot;:-100},{&quot;lightness&quot;:52},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;water&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#0078FF&quot;},{&quot;saturation&quot;:-13.200000000000003},{&quot;lightness&quot;:2.4000000000000057},{&quot;gamma&quot;:1}]},{&quot;featureType&quot;:&quot;poi&quot;,&quot;stylers&quot;:[{&quot;hue&quot;:&quot;#00FF6A&quot;},{&quot;saturation&quot;:-1.0989010989011234},{&quot;lightness&quot;:11.200000000000017},{&quot;gamma&quot;:1}]}]">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3238.7126481039577!2d51.436856875711584!3d35.733284927112926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3f8e03007a9c8115%3A0x520e27959ef11589!2z2LTYsdqp2Kog2LfYsdin2K3bjCDYs9in24zYqiDahtmG2KfYsSDYrtuM2KfZhSAtINi02LnYqNmHINuy!5e0!3m2!1sen!2sus!4v1712592166781!5m2!1sen!2sus"
            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe><br />
    </section>
@endsection
