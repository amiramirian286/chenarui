@extends('layout.header')
@section('page_name')
    پرسش های متداول
@endsection
@section('content')
    <section class="faq-breadscrumb pt-0">
        <div class="container-fluid-lg">
            <div class="row">
                <div class="col-12">
                    <div class="breadscrumb-contain">
                        <h2>سؤالات متداول</h2>
                        <p>
                            مفتخریم که در {{ $shop_name }} بهترین خدمات را ارائه می کنیم و بهترین برندها را با بهترین
                            قیمت بازار و خدمات مشاوره کاملا رایگان برای شما عزیزان فراهم کرده ایم. تعدادی از پرسش های
                            پرتکرار که کاربران و مشتریان بطور مکرر از ما پرسیده اند را در این صفحه پاسخ می دهیم.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    <section class="faq-contain">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="slider-4-2 product-wrapper">
                        <div>
                            <div class="faq-top-box" style="height:100%">
                                <div class="faq-box-icon">
                                    <img src="{{asset('assets/images/inner-page/faq/start.png')}}" class="blur-up lazyload"
                                        alt="">
                                </div>

                                <div class="">
                                    <h3>ارسال سریع</h3>
                                    <p>هر سفارشی که داشته باشید در سریع ترین زمان ممکن و صحیح و سالم به دست شما خواهد رسید.</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="faq-top-box" style="height:100%">
                                <div class="faq-box-icon">
                                    <img src="{{asset('assets/images/inner-page/faq/help.png')}}" class="blur-up lazyload" alt="">
                                </div>

                                <div class="">
                                    <h3>مشاوره رایگان</h3>
                                    <p>به تمام سؤالات داروئی و بهداشتی شما پاسخ داده و مشاوره کاملا رایگان می دهیم.</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="faq-top-box" style="height:100%">
                                <div class="faq-box-icon">
                                    <img src="{{asset('assets/images/inner-page/faq/price.png')}}" class="blur-up lazyload"
                                        alt="">
                                </div>

                                <div class="">
                                    <h3>بهترین قیمت ها</h3>
                                    <p>نیازی نیست هیچ دارو و یا لوازم آرایشی بهداشتی را گران بخرید. حتی کمیاب ترین محصولات را با قیمت مصوب به دستتان می رسانیم.</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="faq-top-box" style="height:100%">
                                <div class="faq-box-icon">
                                    <img src="{{asset('assets/images/inner-page/faq/contact.png')}}" class="blur-up lazyload"
                                        alt="">
                                </div>

                                <div class="">
                                    <h3>پشتیبانی تلفنی</h3>
                                    <p>در طول ساعات کار داروخانه، همکاران ما در بخش پشتیبانی آماده اند تا به تماس های شما پاسخ دهند.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="faq-box-contain section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-xxl-4">
                    <div class="faq-contain p-sticky">
                        <h2>سوالات متداول</h2>
                        <p>
                            در این بخش می توانید پاسخ ما به سؤالات پرتکرار را ببینید. اگر چنانچه سؤال شما در بین این موارد نبود، می توانید از یکی از راه های ارتباطی ما استفاده کنید و پاسخ سؤال خود را بیابید.
                        </p>
                        <p>
                            <a
                            href="{{ route('contact') }}" class="theme-color text-decoration-underline">با پشتیبانی ما تماس بگیرید</a>
                        </p>
                    </div>
                </div>

                <div class="col-xxl-7 ms-auto">
                    <div class="faq-accordion">
                        <div class="accordion" id="accordionExample">
                            
                            @foreach($faqs as $faq)
     
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo{{ $faq->id }}" aria-expanded="false" aria-controls="collapseTwo">
                                        {{ $faq->title }}
                                         <i class="fa-solid fa-angle-down"></i>
                                    </button>
                                </h2>
                                <div id="collapseTwo{{ $faq->id }}" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>{!! $faq->des !!}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
