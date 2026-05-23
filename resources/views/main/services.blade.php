@extends('layout.header')
@section('page_name')
    شرکت طراحی سایت و اپلیکیشن چنار خیام | خدمات
@endsection

@section('meta')
@endsection

@section('content')
    <x-breadcrumb title="خدمات چنار خیام" :category="['خدمات چنار خیام']" subtitle="خدمات چنار خیام" />
    <section class="container pt-3 mb-3">
        <h2 class="h3 block-title text-center"> خدمات چنار خیام </h2>
        <div class="row pt-5 mt-30">
            @foreach ($services as $service)
                <div class="col-lg-4 col-sm-6 mb-30 pb-5">
                    <a class="card" href="{{ $service->link }}">
                        <div class="box-shadow bg-white rounded-circle mx-auto"
                            style="width: 90px; height: 90px; margin-top: -45px;"><img class="d-block mx-auto"
                                src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->title }}"></div>
                        <div class="card-body text-center">
                            <h3 class="card-title pt-1">{{ $service->title }}</h3>
                            <div class="card-text text-sm text-muted"> {!! $service->short_des !!}
                            </div><span class="text-sm text-uppercase font-weight-bold">بیشتر بدانید&nbsp;<i
                                    class="fe-icon-arrow-left"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endsection
