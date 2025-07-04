@extends('layout.header')
@section('meta')
    @foreach ($certificate as $item)
        @if ($item->meta)
            {!! $item->meta !!}
        @endif
    @endforeach
@endsection
@section('page_name')
مجوزها
@endsection
@section('content')
<x-breadcrumb title="مجوزها" :category="['مجوزها']" />


    @foreach ($certificate as $item)
        <section class="fresh-vegetable-section section-lg-space">
            <div class="container-fluid-lg">
                <div class="row gx-xl-5 gy-xl-0 g-3 ratio_148">
                    <div class="col-xl-12 row col-12 m-auto">
                        <div class="fresh-contain p-center-left">
                            <div>
                                <div class="review-title">
                                    <h3>
                                        {{ $item->title }}
                                    </h3>
                                </div>
                                <div class="delivery-list">
                                    @if ($item->image)
                                        <img src="/storage/{{ $item->image }}"
                                            style="width:100%;margin-bottom:15px">
                                    @endif
                                    {!! $item->des !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach
    <style>
        .delivery-list p {
            text-align: justify;
        }
    </style>
@endsection
