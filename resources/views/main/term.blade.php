@extends('layout.header')
@section('page_name')
    قوانین و مقررات
@endsection
@section('content')
    <x-breadcrumb title="قوانین و مقررات" :category="['قوانین و مقررات']" />
    <section class="faq-box-contain section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12 ms-auto">
                    <div class="faq-accordion">
                        <div class="accordion" id="accordionExample">
                            @foreach ($terms as $term)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo{{ $term->id }}" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            {{ $term->title }}
                                            <i class="fa-solid fa-angle-down"></i>
                                        </button>
                                    </h2>
                                    <div id="collapseTwo{{ $term->id }}" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>{!! $term->des !!}</p>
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


    <style>
        .delivery-list p {
            text-align: justify;
        }
    </style>
@endsection
