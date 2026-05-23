@extends('layout.header')
@section('page_name')
    حساب کاربری
@endsection
@section('content')
    <x-breadcrumb title="حساب کاربری" :category="['حساب کاربری']" subtitle="حساب کاربری کاربر شرکت چنارخیام" />
    <div class="container mb-4">
        <div class="row">
            <x-user-sidebar/>
        </div>
    </div>
@endsection
