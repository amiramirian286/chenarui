@extends('layout.header')
@section('page_name')
    پرسش های متداول
@endsection
@section('content')
    <x-breadcrumb title="سوالات متداول" :category="['سوالات متداول']" subtitle="سوالات متداول کاربران" />
     
     <section class="container pb-5 mb-2">
            <div class="row">
                <!-- Sidebar-->
                <div class="col-xl-3 col-lg-4">
                    <a class="offcanvas-toggle" href="#help-sidebar" data-toggle="offcanvas"><i class="fe-icon-sidebar"></i></a>
                    <aside class="offcanvas-container" id="help-sidebar">
                        <div class="offcanvas-scrollable-area px-4 pt-5 px-lg-0 pt-lg-0"><span class="offcanvas-close"><i class="fe-icon-x"></i></span></div>
                        <nav class="list-group"><a class="list-group-item active" href="#accordin">سوالات رایج کاربران</a></nav>
                    </aside>
                </div>
                <!-- Content-->
                <div class="col-xl-9 col-lg-8">
                    <div class="accordion" id="accordion" role="tablist">
                        @foreach ($faqs as $faq )
                            <div class="card">
                                <div class="card-header" role="tab">
                                    <h6><a @if($loop->iteration>1) class="collapsed" @endif href="#question-{{ $faq->id }}" data-toggle="collapse" id="q-{{$faq->id}}">{{$faq->title}}</a></h6>
                                </div>
                                <div class="collapse {{$loop->iteration == 1 ? 'show' : ''}}" id="question-{{$faq->id}}" data-parent="#accordion" role="tabpanel">
                                    <div class="card-body">
                                        <p style="text-align: justify;">{!! $faq->des !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                         
                    </div>
                </div>
            </div>
        </section>
        <!-- Submit Request-->
        <section class="container pb-5 mb-3">
            <div class="alert alert-image-bg text-center py-5 px-4" style="background-image: url({{asset("assets/images/Question-mark-banner.webp")}}); padding-top:100px !important">
                <h2 class="h4 mb-4">آیا جواب سوال خود را پیدا نکرده اید؟ ما می توانیم کمک کنیم.</h2>
                <p class="pb-3">با ما تماس بگیرید و به هر سؤالی که داشته باشید جواب می‌دهیم</p><a class="btn btn-primary" href="{{ $header_phone->link }}">تماس مستقیم</a>
            </div>
        </section>
@endsection
