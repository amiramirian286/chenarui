@extends('layout.header')
@section('page_name')
    اطلاعات کاربری من
@endsection
@section('content')
    <x-breadcrumb title="اطلاعات کاربری" :category="['حساب کاربری', 'اطلاعات کاربری']" />

    <section class="user-dashboard-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row">
                <x-user-sidebar />
                <div class="col-xxl-9 col-lg-8">
                    <button class="btn left-dashboard-show btn-animation btn-md fw-bold d-block mb-4 d-lg-none">نمایش
                        منو</button>
                    <div class="dashboard-right-sidebar">
                        <div class="tab-content" id="pills-tabContent">

                            <div class="tab-pane fade show active" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab">
                                <div class="dashboard-profile">
                                    <div class="title">
                                        <h2>اطلاعات کاربری من</h2>
                                    </div>
                                    
                                    <x-msg-handle/>
                                    <div class="profile-tab dashboard-bg-box">
                                        <div class="dashboard-title dashboard-flex">
                                            <h3>حساب شما</h3>
                                            <button class="btn btn-sm theme-bg-color text-white" data-bs-toggle="modal"
                                                data-bs-target="#edit-profile">ویرایش حساب کاربری</button>
                                        </div>

                                        <ul>
                                            <li>
                                                <h5>نام :</h5>
                                                <h5>{{ Auth::user()->fname }}</h5>
                                            </li>
                                            <li>
                                                <h5>نام خانوادگی :</h5>
                                                <h5>
                                                    @if (Auth::user()->lname)
                                                        {{ Auth::user()->lname }}
                                                    @else
                                                        -
                                                    @endif
                                                </h5>
                                            </li>
                                            <li>
                                                <h5>شماره موبایل :</h5>
                                                <h5>{{ Auth::user()->phone }}</h5>
                                            </li>
                                            <li>
                                                <h5>شماره شبا(بدون IR) :</h5>
                                                @if(Auth::user()->iban)
                                                    <h5>IR-{{ Auth::user()->iban }}</h5>
                                                @endif
                                            </li>
                                            <li>
                                                <h5>آدرس ایمیل :</h5>
                                                <h5>
                                                    @if (Auth::user()->email)
                                                        {{ Auth::user()->email }}
                                                    @else
                                                        -
                                                    @endif
                                                </h5>
                                            </li>
                                            <li>
                                                <h5>تاریخ عضویت :</h5>
                                                <h5>{{ \Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime(Auth::user()->created_at)) }}
                                                </h5>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade theme-modal" id="edit-profile" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel3">ویرایش حساب کاربری</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('user.user-profile-update') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="companyName" class="form-label">نام</label>
                            <input type="text" class="form-control" id="fname" name="fname"
                                value="{{ Auth::user()->fname }}">
                        </div>

                        <div class="mb-3">
                            <label for="emailAddress" class="form-label">نام خانوادگی</label>
                            <input type="text" class="form-control" id="lname" name="lname"
                                value="{{ Auth::user()->lname }}">
                        </div>
                        <div class="mb-3">
                            <label for="emailAddress" class="form-label">شماره شبا (بدون IR)</label>
                            <input type="text" class="form-control" id="iban" name="iban"
                                value="{{ Auth::user()->iban }}">
                        </div>

                        <div class="mb-3">
                            <label for="established" class="form-label">آدرس ایمیل</label>
                            <input type="email" class="form-control" id="email" name="email"
                                oninvalid="document.getElementById('invalids5').style.display='block'; setCustomValidity('فرمت ایمیل نادرست است')"
                                oninput="setCustomValidity('')" value="{{ Auth::user()->email }}">
                            <p class="invalids" id="invalids5" style="color:#ff5353">*فرمت ایمیل نادرست است</p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-animation btn-md fw-bold"
                                data-bs-dismiss="modal">لغو</button>
                            <button type="submit" class="btn theme-bg-color btn-md fw-bold text-light">ذخیره</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
