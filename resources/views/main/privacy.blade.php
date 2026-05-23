@extends('layout.header')

@section('page_name')
    سیاست های حریم خصوصی
@endsection
@section('content')
    <x-breadcrumb title="سیاست های حریم خصوصی" :category="['سیاست های حریم خصوصی']" subtitle="سیاست های حریم خصوصی چنارخیام" />
         <section class="container pb-5 mb-2">
            <div class="row">
                <!-- Content-->
                <div class="col-xl-12 col-lg-12">
                    <div class="accordion" id="accordion" role="tablist">
                        @foreach ($privacies as $privacy )
                            <div class="card">
                                <div class="card-header" role="tab">
                                    <h6><a @if($loop->iteration>1) class="collapsed" @endif href="#question-{{ $privacy->id }}" data-toggle="collapse" id="q-{{$privacy->id}}">{{$privacy->title}}</a></h6>
                                </div>
                                <div class="collapse {{$loop->iteration == 1 ? 'show' : ''}}" id="question-{{$privacy->id}}" data-parent="#accordion" role="tabpanel">
                                    <div class="card-body">
                                        <p style="text-align: justify;">{!! $privacy->des !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                         
                    </div>
                </div>
            </div>
        </section>
@endsection
