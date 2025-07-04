@extends('layout.header')
@section('page_name')
    نظرات من
@endsection
@section('content')
    <x-breadcrumb title="نظرات من" :category="['نظرات من']" />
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
                                        <h2>نظرات من</h2>
                                    </div>
                                    <x-msg-handle />
                                    <div class="table-responsive dashboard-bg-box">
                                        @if (count(Auth::user()->reviews) > 0)
                                            <table class="table product-table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">محصول</th>
                                                        <th scope="col">امتیاز شما</th>
                                                        <th scope="col">نظر شما</th>
                                                        <th scope="col">تاریخ</th>
                                                        <th scope="col">وضعیت</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach (Auth::user()->reviews as $item)
                                                        <tr>
                                                            <td class="product-image">
                                                                <a href="{{ route('product.detail', $item->product->id) }}">
                                                                    <img src="{{ asset('/storage/' . $item->product->image_path) }}"
                                                                        class="img-fluid" alt="">
                                                                </a>
                                                            </td>
                                                            <td>
                                                                <div class="product-rating"
                                                                    style="display: flex;justify-content: center;">
                                                                    <ul class="rating">
                                                                        <li>
                                                                            <i data-feather="star" @if($item->rate>=1)
                                                                                class="fill" @endif></i>
                                                                        </li>
                                                                        <li>
                                                                            <i data-feather="star"  @if($item->rate>=2)
                                                                            class="fill" @endif></i>
                                                                        </li>
                                                                        <li>
                                                                            <i data-feather="star"  @if($item->rate>=3)
                                                                            class="fill" @endif></i>
                                                                        </li>
                                                                        <li>
                                                                            <i data-feather="star"  @if($item->rate>=4)
                                                                            class="fill" @endif></i>
                                                                        </li>
                                                                        <li>
                                                                            <i data-feather="star"  @if($item->rate>=5)
                                                                            class="fill" @endif></i>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <h6 style="text-wrap:wrap;">{{ $item->cm }}</h6>
                                                            </td>
                                                            <td>
                                                                <h6>{{\Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime($item->created_at))}}
                                                                </h6>
                                                            </td>
                                                            <td>
                                                                <label class="success">
                                                                    @if ($item->is_show == 1)
                                                                        در حال نمایش
                                                                    @else
                                                                        تأیید نشده
                                                                    @endif
                                                                </label>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            شما برای محصولی، نظری ثبت نکرده اید.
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
