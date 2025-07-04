@extends('layout.header')

@section('page_name')
    سیاست های حریم خصوصی
@endsection
@section('content')
    <x-breadcrumb title="سیاست های حریم خصوصی" :category="['سیاست های حریم خصوصی']" />

    <section class="faq-box-contain section-b-space">
        <div class="container">
            <div class="row">


                <div class="col-xxl-12 ms-auto">
                    <div class="faq-accordion">
                        <div class="accordion" id="accordionExample">

                            @foreach ($privacies as $privacy)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo{{ $privacy->id }}" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            {{ $privacy->title }}
                                            <i class="fa-solid fa-angle-down"></i>
                                        </button>
                                    </h2>
                                    <div id="collapseTwo{{ $privacy->id }}" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>{!! $privacy->des !!}</p>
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
