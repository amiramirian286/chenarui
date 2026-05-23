@extends('layout.header')
@section('content')
@section('page_name')
    {{ $shop_name }} |

    فروشگاه سایت آماده
@endsection

<x-breadcrumb title="فروشگاه سایت آماده" :category="['سایت آماده', $category->title ?? '']"
    subtitle="خرید سایت آماده و ساخت سایت حرفه ای با سئوی قوی + طراحی سایت تخصصی" />

<x-msg-handle />
<div class="container">

    <div class="row">
        @foreach ($products as $product)
            <x-product :product="$product" />
        @endforeach
    </div>
</div>

@endsection
