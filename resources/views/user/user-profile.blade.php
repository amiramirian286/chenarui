@extends('layout.header')
@section('page_name')
    اطلاعات کاربری من
@endsection
@section('content')
    <x-breadcrumb title="اطلاعات کاربری" :category="['حساب کاربری', 'اطلاعات کاربری']" subtitle="اطلاعات کاربری کاربر شرکت چنارخیام" />

  
    <div class="container mb-4">
        <x-msg-handle/>
        <div class="row">
            <x-user-sidebar />
            <div class="col-lg-8 pb-5">
                <form class="row" method="post" action="{{ route('user.user-profile-update') }}">
                    @csrf
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="account-fn">نام <span class="text-danger">*</span></label>
                            <input class="form-control" name="fname" type="text" id="account-fn" value="{{ Auth::user()->fname }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="account-ln">نام خانوادگی <span class="text-danger">*</span></label>
                            <input class="form-control" name="lname" type="text" id="account-ln" value="{{ Auth::user()->lname }}" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="account-email">آدرس ایمیل</label>
                            <input class="form-control" name="email" type="email" id="account-email" value="{{ Auth::user()->email }}">
                        </div>
                    </div>
                  <button class="btn btn-primary" type="submit" >ذخیره تغییرات</button>

                </form>
            </div>
        </div>
    </div>
@endsection
