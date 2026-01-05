@extends('layout.header')
@section('page_name')
    ویرایش آدرس
@endsection
@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
        integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin="" />
    <x-breadcrumb title="حساب کاربری" :category="['حساب کاربری', 'آدرس‌های من', 'مشاهده آدرس']" />
    <section class="user-dashboard-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row">
                <x-user-sidebar />
                <div class="col-xxl-9 col-lg-8">

                    <button class="btn left-dashboard-show btn-animation btn-md fw-bold d-block mb-4 d-lg-none">نمایش
                        منو</button>
                    <div class="dashboard-right-sidebar">
                        <div class="tab-content" id="pills-tabContent">
                            <!-- Addresses -->
                            <div class="tab-pane fade show active" id="pills-address" role="tabpanel"
                                aria-labelledby="pills-address-tab">
                                <div class="dashboard-order">
                                    <div class="title">
                                        <h2> آدرس من </h2>
                                    </div>
                                    <x-msg-handle />
                                    <div id="error_log">

                                    </div>
                                    <form id="edit_address" class="modal-body">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-6 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <input disabled required type="text" class="form-control" id="name"
                                                        name="name" value="{{ $address->name }}"
                                                        placeholder="نام آدرس را وارد کنید"
                                                        oninvalid="document.getElementById('invalids').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids').style.display='none'">
                                                    <label for="name">عنوان آدرس
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids" class="invalids text-danger">تکمیل این فیلد الزامی است
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <input required disabled type="text" class="form-control" id="fname"
                                                        name="fname" value="{{ $address->fname }}" maxlength="50"
                                                        placeholder="نام تحویل گیرنده را وارد کنید"
                                                        oninvalid="document.getElementById('invalids2').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids2').style.display='none'">
                                                    <label for="fname">نام گیرنده
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids2" class="invalids text-danger">تکمیل این فیلد الزامی است
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <input disabled required type="text" class="form-control" id="lname"
                                                        name="lname" value="{{ $address->lname }}" maxlength="50"
                                                        placeholder="نام خانوادگی تحویل گیرنده را وارد کنید"
                                                        oninvalid="document.getElementById('invalids3').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids3').style.display='none'">
                                                    <label for="lname">نام خانوادگی گیرنده
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids3" class="invalids text-danger">تکمیل این فیلد الزامی است
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <input disabled required type="number" class="form-control" minlength="11"
                                                        id="phone" name="phone" value="{{ $address->phone }}"
                                                        placeholder="شماره تماس تحویل گیرنده را وارد کنید"
                                                        oninvalid="document.getElementById('invalids4').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids4').style.display='none'">
                                                    <label for="phone">شماره تماس گیرنده
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids4" class="invalids text-danger">تکمیل این فیلد الزامی است
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 form-floating mb-4 theme-form-floating">
                                                <select disabled class="form-control" id="province-dropdown" name="province_id"
                                                    required
                                                    oninvalid="document.getElementById('invalids5').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                    oninput="setCustomValidity('');document.getElementById('invalids5').style.display='none'">
                                                    @foreach ($provinces as $province)
                                                        <option @if ($province->id == $address->id) selected @endif
                                                            value="{{ $province->id }}">
                                                            {{ $province->title }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="province">استان</label>
                                                <p id="invalids5" class="invalids text-danger">تکمیل این فیلد الزامی است</p>
                                            </div>

                                            <div class="col-lg-4 form-floating mb-4 theme-form-floating">
                                                <select disabled class="form-control" id="city-dropdown" name="city_id" required
                                                    oninvalid="document.getElementById('invalids6').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                    oninput="setCustomValidity('');document.getElementById('invalids6').style.display='none'">
                                                    @foreach ($cities as $city)
                                                        <option @if ($city->id == $address->city_id) selected @endif
                                                            value="{{ $city->id }}">
                                                            {{ $city->title }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="city">شهر</label>
                                                <p id="invalids6" class="invalids text-danger">تکمیل این فیلد الزامی است
                                                </p>
                                            </div>

                                            <div class="col-lg-4 form-floating mb-4 theme-form-floating">
                                                <select disabled required class="form-control" id="neighbourhood-dropdown"
                                                    name="neighbourhood_id"
                                                    oninvalid="document.getElementById('invalids7').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                    oninput="setCustomValidity('');document.getElementById('invalids7').style.display='none'">
                                                    @foreach ($neighbourhoods as $neighbourhood)
                                                        <option @if ($neighbourhood->id == $address->neighbourhood_id) selected @endif
                                                            value="{{ $neighbourhood->id }}">
                                                            {{ $neighbourhood->title }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="neighbourhood">محله</label>
                                                <p id="invalids7" class="invalids text-danger">تکمیل این فیلد الزامی است
                                                </p>
                                            </div>

                                            <div class="form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <textarea disabled required class="form-control" placeholder="" maxlength="140" id="address" name="address"
                                                        style="height: 100px"
                                                        oninvalid="document.getElementById('invalids8').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids8').style.display='none'">{{ $address->address }}</textarea>
                                                    <label for="address">آدرس
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids8" class="invalids text-danger">تکمیل این فیلد الزامی
                                                        است</p>
                                                </div>
                                            </div>


                                            <div class="col-lg-4 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <input disabled required type="number" class="form-control" id="number"
                                                        name="number" value="{{ $address->phone }}"
                                                        placeholder="پلاک را وارد کنید"
                                                        oninvalid="document.getElementById('invalids10').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids10').style.display='none'">
                                                    <label for="number">پلاک
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids10" class="invalids text-danger">تکمیل این فیلد الزامی
                                                        است</p>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <input disabled required type="number" class="form-control" id="unit"
                                                        name="unit" value="{{ $address->unit }}"
                                                        placeholder="واحد را وارد کنید"
                                                        oninvalid="document.getElementById('invalids311').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids311').style.display='none'">
                                                    <label for="unit">واحد
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids311" class="invalids text-danger">تکمیل این فیلد الزامی
                                                        است</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <input disabled required type="number" class="form-control" id="postcode"
                                                        name="postcode" value="{{ $address->postcode }}"
                                                        placeholder="کد پستی را وارد کنید"
                                                        oninvalid="document.getElementById('invalids312').style.display='block'; setCustomValidity('تکمیل این فیلد الزامی می‌باشد')"
                                                        oninput="setCustomValidity('');document.getElementById('invalids312').style.display='none'">
                                                    <label for="postcode">کد پستی
                                                        {{-- <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <p id="invalids312" class="invalids text-danger">تکمیل این فیلد الزامی
                                                        است</p>
                                                </div>
                                            </div>

                                            <div class="col-lg-12 form-floating mb-4 theme-form-floating">
                                                <div class="form-floating theme-form-floating log-in-form">
                                                    <textarea disabled required class="form-control" placeholder="Leave a comment here" id="address" name="description"
                                                        style="height: 100px">{{ $address->description }}</textarea>
                                                    <label for="address">توضیحات</label>
                                                </div>
                                            </div>

                                            <div class="col-lg-12 col-md-12 mb-4">
                                                <div class="form-group"
                                                    style="height: 200px;text-align:right;position: relative;">
                                                    <div id="map"
                                                        style="width: 100%;height: 90%; border-radius: 20px 20px 0 0;z-index:1;">
                                                    </div>
                                                   
                                                    
                                                    <input required type="hidden" id="lat" name="lat"
                                                        value="{{ $address->lat }}">
                                                    <input required type="hidden" id="lng" name="lng"
                                                        value="{{ $address->lng }}">
                                                </div>
                                            </div>

                                            <input required type="hidden" id="id" name="id"
                                                value="{{ $address->id }}">

                                            {{--<button type="submit" class="btn theme-bg-color btn-md text-white">ویرایش
                                                آدرس</button>--}}
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- Addresses -->
                            <script>
                                function provinceChange() {
                                    var proId = $('#province').val();
                                    $('.city').hide();
                                    $('.provId-' + proId).show();
                                    $('#city').removeAttr('disabled');
                                }
                                $(function() {
                                    $('#edit_address').on('submit', function(e) {
                                        e.preventDefault();
                                        var latCheck = $("#lat").val();
                                        var lngCheck = $("#lng").val();
                                        if (latCheck && lngCheck) {
                                            $.ajax({
                                                type: 'post',
                                                url: '{{ route('user.user-address-update') }}',
                                                data: $('#edit_address').serialize(),
                                                success: function(data) {
                                                    // alert(data);
                                                    if (data == 'ok') {
                                                        window.location.href = "{{ route('user.user-addresses') }}";
                                                    } else if (data == 'login') {
                                                        window.location.href = "{{ route('login') }}";
                                                    }
                                                },
                                                error: function(xhr) {
                                                    // فرض می‌کنیم که خطاها به صورت JSON با ساختار { errors: { field: [msg1, msg2, ...] } } برمی‌گردند
                                                    let errors = xhr.responseJSON.errors;
                                                    let errorMsgHtml = '';

                                                    // اگر از کامپوننت Blade استفاده می‌کنید، می‌توانید markup دلخواه مشابه آن ایجاد کنید.
                                                    // به عنوان مثال:
                                                    $.each(errors, function(field, messages) {
                                                        messages.forEach(function(message) {
                                                            errorMsgHtml +=
                                                                `<div class="alert alert-danger" style="display: flex;align-items: center;justify-content: space-between;"> <div class="txt-danger">${message}</div> <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="margin-top: 16px;"></button></div>`;
                                                        });
                                                    });

                                                    $('#error_log').html(errorMsgHtml);
                                                }
                                            });
                                        } else {
                                            alert('انتخاب موقعیت روی نقشه الزامی می باشد.')
                                        }

                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        .leaflet-top .leaflet-left .leaflet-control-zoom .leaflet-bar .leaflet-control {
            z-index: 0 !important;
        }
    </style>
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
        integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.74.0/dist/L.Control.Locate.min.js" charset="utf-8">
    </script>
    <script>
        var map = L.map("map").setView([{{ $address->lat }}, {{ $address->lng }}], 10);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png").addTo(map);
        var counter = 0;
        var marker;
        var latn = Number(sessionStorage.getItem("lat"));
        var lngn = Number(sessionStorage.getItem("lng"));

        if (latn && lngn) {
            marker = new L.Marker([latn, lngn]).addTo(map);
            document.getElementById('lat').value = latn;
            document.getElementById('lng').value = lngn;
            console.log("$$")
            const xhttp1 = new XMLHttpRequest();
            
            xhttp1.open("GET",
                "https://map.ir/fast-reverse?x-api-key=eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6IjdiODJkMTIzZTA3M2YzZDY2YzgwY2FhZmQ0MjE4ZDFiMGI4Mzk3NmMzNjBkYWFlYTFlMzFhMmEzMzE0ODI4MzI4YmQ4ODA4Y2VkMTI5ODcxIn0.eyJhdWQiOiIyMzQwMCIsImp0aSI6IjdiODJkMTIzZTA3M2YzZDY2YzgwY2FhZmQ0MjE4ZDFiMGI4Mzk3NmMzNjBkYWFlYTFlMzFhMmEzMzE0ODI4MzI4YmQ4ODA4Y2VkMTI5ODcxIiwiaWF0IjoxNjkwNTM1NDI1LCJuYmYiOjE2OTA1MzU0MjUsImV4cCI6MTY5MzEyNzQyNSwic3ViIjoiIiwic2NvcGVzIjpbImJhc2ljIl19.eLyrH6emvsZ6wtFv-HTrFhjQor34zb_VOGVFQFDhEeH9ATfhKEDFmGIa6rL8LayBleTXq7xjnf8-hq1xdC_S2l-ixa7bVzXcXr7qM5ts4lqe19PrGlQ4a0gRlURQum4FAmxilvMkTsbx2pgrfRPgZgoPBh5Eh2uJfv3FQMKX2dGULZQVj26msVS107DnWSoNLQmSQ2molzhKcvHDczjkv-bwagFojgRGcPgl96aXnNA6jPWm5v_yIkzvN1O4h7H42BPzm-y8mLQDrLWRL0EsusbcGvN0ZkIHWk1fXalNxZd7BhNyudFCWT9HViE1-_rEXj1zC9hIo6QO-29mJcDTkg&lat=" +
                latn + "&lon=" + lngn);
            xhttp1.send();
            counter++;
        }

   

        function loadAddressOrigin(lat, lng) {
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function() {
                // window.myorigin = JSON.parse(this.responseText).address_compact;
                document.getElementById('9').value = JSON.parse(this.responseText).address_compact;
                console.log(JSON.parse(this.responseText).address_compact);
            }
            xhttp.open("GET",
                "https://map.ir/fast-reverse?x-api-key=eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6IjdiODJkMTIzZTA3M2YzZDY2YzgwY2FhZmQ0MjE4ZDFiMGI4Mzk3NmMzNjBkYWFlYTFlMzFhMmEzMzE0ODI4MzI4YmQ4ODA4Y2VkMTI5ODcxIn0.eyJhdWQiOiIyMzQwMCIsImp0aSI6IjdiODJkMTIzZTA3M2YzZDY2YzgwY2FhZmQ0MjE4ZDFiMGI4Mzk3NmMzNjBkYWFlYTFlMzFhMmEzMzE0ODI4MzI4YmQ4ODA4Y2VkMTI5ODcxIiwiaWF0IjoxNjkwNTM1NDI1LCJuYmYiOjE2OTA1MzU0MjUsImV4cCI6MTY5MzEyNzQyNSwic3ViIjoiIiwic2NvcGVzIjpbImJhc2ljIl19.eLyrH6emvsZ6wtFv-HTrFhjQor34zb_VOGVFQFDhEeH9ATfhKEDFmGIa6rL8LayBleTXq7xjnf8-hq1xdC_S2l-ixa7bVzXcXr7qM5ts4lqe19PrGlQ4a0gRlURQum4FAmxilvMkTsbx2pgrfRPgZgoPBh5Eh2uJfv3FQMKX2dGULZQVj26msVS107DnWSoNLQmSQ2molzhKcvHDczjkv-bwagFojgRGcPgl96aXnNA6jPWm5v_yIkzvN1O4h7H42BPzm-y8mLQDrLWRL0EsusbcGvN0ZkIHWk1fXalNxZd7BhNyudFCWT9HViE1-_rEXj1zC9hIo6QO-29mJcDTkg&lat=" +
                lat + "&lon=" + lng);
            xhttp.send();
        }


        function sabCheck() {
            atlat = document.getElementById('lat').value;
            atlng = document.getElementById('lng').value;
            if (atlng == null || atlng === 'undefined' || atlng == '' || atlat == null || atlat === 'undefined' || atlat ==
                '') {
                alert('لطفا مکان خود را روی نقشه تکمیل نمائید')
            } else
            if (document.getElementById('1').value != '' &&
                document.getElementById('2').value != '' &&
                document.getElementById('3').value != '' &&
                document.getElementById('4').value != '' &&
                document.getElementById('5').value != '' &&
                document.getElementById('6').value != '' &&
                document.getElementById('7').value != '' &&
                document.getElementById('8').value != '' &&
                document.getElementById('9').value != '' &&
                document.getElementById('10').value != '' &&
                atlat != '' && atlng != ''
            ) {
                document.getElementById('format').submit();
            } else {
                document.getElementById('atbt').style = 'block';
                document.getElementById('savebtn').style.display = 'none';

            }
        }
    </script>
@endsection
