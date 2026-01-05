@extends('layout.header')
@section('page_name')
    تماس با ما
@endsection
@section('content')
    <x-breadcrumb title="تماس با ما" :category="['تماس با ما']" />
    <section class="contact-box-section mb-5">
        <div class="container-fluid-lg">
        <x-msg-handle/>
            <div class="row g-lg-5 g-3">

                <div class="col-lg-6">
                    <div class="left-sidebar-box">


                        <div class="contact-detail">
                            <div class="row g-4">
                                @foreach ($contacts as $contact)
                                    @if ($contact->type == 'phone')
                                        <div class="col-sm-12">
                                            <div class="contact-detail-box">
                                                <div class="contact-icon">
                                                    <i class="fa-solid fa-phone"></i>
                                                </div>
                                                <div class="contact-detail-title">
                                                    <h3>{{ $contact->title }}</h3>
                                                </div>

                                                <div class="contact-detail-contain">
                                                    <a href="{{ $contact->link }}">
                                                        <p>{{ $contact->name }}</p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($contact->type == 'email')
                                        <div class="col-sm-12">
                                            <div class="contact-detail-box">
                                                <div class="contact-icon">
                                                    <i class="fa-solid fa-envelope"></i>
                                                </div>
                                                <div class="contact-detail-title">
                                                    <h3>{{ $contact->title }}</h3>
                                                </div>

                                                <div class="contact-detail-contain">
                                                    <a href="{{ $contact->link }}">
                                                        <p>{{ $contact->name }}</p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($contact->type == 'office')
                                        <div class="col-sm-12">
                                            <div class="contact-detail-box">
                                                <div class="contact-icon">
                                                    <i class="fa-solid fa-location-dot"></i>
                                                </div>
                                                <div class="contact-detail-title">
                                                    <h4>{{ $contact->title }}</h4>
                                                </div>

                                                <div class="contact-detail-contain">
                                                    <a href="{{ $contact->link }}">
                                                        <p>{{ $contact->name }}</p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="title d-xxl-none d-block">
                        <h2>تماس با ما</h2>
                    </div>
                   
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
                        <button class="btn btn-animation btn-md fw-bold ms-auto" type="submit">ارسال پیام</button>
                    </form>
                </div>
            </div>

        </div>
    </section>
    <section class="contact-box-section mb-5 pt-0">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3241.6101034349276!2d51.41638045807931!3d35.66197668185128!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3f8e01e1f4da0ef3%3A0xcae80abbed0aaeee!2z2KfYs9iq2KfZhiDYqtmH2LHYp9mG2Iwg2KrZh9ix2KfZhtiMINmF2YbYt9mC2Ycg27HbstiMINiu24zYp9io2KfZhiDYrtuM2KfZhdiMINin24zYsdin2YY!5e0!3m2!1sfa!2sus!4v1751878840851!5m2!1sfa!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
@endsection
