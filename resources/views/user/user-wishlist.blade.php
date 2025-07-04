@extends('layout.header')
@section('page_name')
    علاقه مندی ها
@endsection
@section('content')
    <x-breadcrumb title="علاقه مندی ها" :category="['علاقه مندی ها']" />
    <section class="user-dashboard-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row">
                <x-user-sidebar />
                <div class="col-xxl-9 col-lg-8">
                    <button class="btn left-dashboard-show btn-animation btn-md fw-bold d-block mb-4 d-lg-none">نمایش
                        منو</button>
                    <div class="dashboard-right-sidebar">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-product" role="tabpanel"
                                aria-labelledby="pills-product-tab">
                                <div class="product-tab">
                                    <div class="title">
                                        <h2>لیست علاقه‌مندی‌های من</h2>
                                    </div>
                                    <x-msg-handle/>
                                    <div class="table-responsive dashboard-bg-box">
                                        @if (count(Auth::user()->wishlists) > 0)
                                            <table class="table product-table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">تصویر</th>
                                                        <th scope="col">نام محصول</th>
                                                        <th scope="col">حذف</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach(Auth::user()->wishlists as $item)
                                                    <tr>
                                                        <td class="product-image">
                                                            <a href="{{ route('product.detail', $item->product->id) }}">
                                                                <img src="{{ asset('/storage/' . $item->product->image_path) }}"
                                                                    class="img-fluid" alt="">
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <h5 style="text-wrap:balance">{{ $item->product->fa_name }}</h5>
                                                            <h6 style="text-wrap:balance">{{ $item->product->en_name }}</h6>
                                                        </td>
                                                        <td class="efit-delete">
                                                            <a class="text-danger"
                                                                href="{{ route('user.delete-wishlist', $item->id) }}">
                                                                <i data-feather="trash-2" class="delete"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            در حال حاضر لیست علاقه مندی‌های شما خالی است.
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
