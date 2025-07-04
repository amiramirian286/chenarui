@extends('layout.header')
@section('page_name')
روش ارسال
@endsection
@section('content')
    <x-breadcrumb title="روش ارسال" :category="['فروشگاه', 'روش ارسال']" />

    <section class="checkout-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row g-sm-4 g-3">

                <x-msg-handle />
                <x-checkout-sidebar />

                <div class="col-xxl-9 col-lg-8">
                    <div class="tab-content" id="progressBar">
                        <div class="tab-pane active" id="d-options" role="tabpanel" aria-labelledby="delivery-option">
                            <form action="{{ route('checkout.show') }}" method="post" id="formSend">
                                @csrf
                                <h2 class="tab-title">روش ارسال</h2>
                                <div class="row g-4">

                                    @foreach ($sends as $i => $send)
                                        <div class="col-12">
                                            <div class="delivery-option">
                                                <div class="row g-4">
                                                    <div class="col-xxl-4 col-sm-6">
                                                        <div class="delivery-category">
                                                            <div class="shipment-detail">
                                                                <div class="form-check custom-form-check">
                                                                    <input class="form-check-input radios" type="radio"
                                                                        name="sendMethod" id="standard{{ $send->id }}"
                                                                        oninvalid="setCustomValidity('لطفا یک گزینه را انتخاب کنید');document.getElementById('invalid').style.display='block' "
                                                                        oninput="checkeds({{ $send->id }})"
                                                                        value="{{ $send->id }}"
                                                                        @if ($i == 0) required @endif>
                                                                    <label class="form-check-label"
                                                                        for="standard{{ $send->id }}">
                                                                        {{ $send->title }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-xxl-4 col-sm-6">
                                                        <div class="delivery-items">
                                                            <div>
                                                                <h5 class="charge text-content">هزینه ارسال
                                                                    @if($send->price)
                                                                        {{ number_format($send->price) }} تومان
                                                                    @else
                                                                        رایگان
                                                                    @endif

                                                                </h5>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="button-group">
                                    <ul class="button-group-list">
                                        <li>
                                            <p class="invalids text-danger" id="invalid">انتخاب یک گزینه الزامی می‌باشد
                                            </p>
                                        </li>

                                        <li>
                                            <button type="button" onclick="submision()" class="btn btn-animation">ادامه :
                                                گزینه
                                                های پرداخت
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        .invalids{
            display: none;
        }
    </style>
    <script>
        $('#invalid').hide();

        var validation = false
        function submision() {
            $('.radios').each(function() {
                if ($(this).attr('checked') !== undefined) {
                    $('#invalid').hide();
                    $('#formSend').submit();
                    validation = true;
                } else {
                    validation = false;
                }
            });

            if(validation){
                $('#invalid').hide();
            }else{
                $('#invalid').show();
            }
        }

        function checkeds(id) {
            $('.radios').attr('checked', false);
            $('#standard' + id).attr('checked', true);
        }
    </script>
@endsection
