@extends('layout.header')
@section('page_name')
    تاریخچه درخواست ها
@endsection
@section('content')
    <x-breadcrumb title="تاریخچه درخواست ها" :category="['کیف پول من', 'تاریخچه درخواست ها']" />
    <section class="user-dashboard-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row">
                <x-user-sidebar />
                <div class="col-xxl-9 col-lg-8">
                    <button class="btn left-dashboard-show btn-animation btn-md fw-bold d-block mb-4 d-lg-none">نمایش
                        منو</button>
                    <div class="dashboard-right-sidebar">
                        <div class="tab-content" id="pills-tabContent">
                            <!-- User Orders -->
                            <div class="tab-pane fade show active" id="pills-order" role="tabpanel"
                                aria-labelledby="pills-order-tab">
                                <div class="dashboard-order">
                                    <div class="title" style="display: flex;justify-content: space-between;">
                                        <h2>درخواست‌های استرداد وجه</h2>
                                        <a href="{{ route('user.user-wallet') }}">
                                            <button class="btn btn-info"
                                                style="padding:5px 15px;background: #ffeb3bad;font-size: 14px;">بازگشت</button>
                                        </a>
                                    </div>

                                    <div class="order-tab dashboard-bg-box">
                                        <div class="table-responsive">
                                            <table class="table order-table">
                                                <thead>
                                                    <tr>
                                                        <th>شناسه</th>
                                                        <th>مبلغ</th>
                                                        <th>تاریخ درخواست</th>
                                                        <th>تاریخ اتمام</th>
                                                        <th>رسید پرداخت</th>
                                                        <th>پاسخ مدیریت</th>
                                                        <th>وضعیت</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @foreach (Auth::user()->withdrawals as $item)
                                                        <tr>
                                                            <td class="border-b">
                                                                <div>{{ $item->id }}</div>
                                                            </td>
                                                            <td>{{ number_format($item->price) }} تومان</td>
                                                            <td>{{ \Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime($item->created_at)) }}
                                                            </td>
                                                            <td>
                                                                @if ($item->status == 3)
                                                                    {{ \Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime($item->updated_at)) }}
                                                                @else
                                                                    --
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if (!is_null($item->file_path))
                                                                    <a href="/storage/{{ $item->file_path }}">مشاهده</a>
                                                                @else
                                                                    --
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if (!is_null($item->response))
                                                                {{ $item->response }}
                                                                @else
                                                                    --
                                                                @endif
                                                            </td>
                                                            <td class="
                                                            
                                                            @if ($item->status == 0)
                                                                    text-warning
                                                                @elseif($item->status == 1)
                                                                    text-success
                                                                @elseif($item->status == 2)
                                                                    text-rejected
                                                                @elseif($item->status == 3)
                                                                    text-primary
                                                                @endif
                                                            ">
                                                                @if ($item->status == 0)
                                                                    درحال بررسی
                                                                @elseif($item->status == 1)
                                                                    تأیید شده
                                                                @elseif($item->status == 2)
                                                                    رد شده
                                                                @elseif($item->status == 3)
                                                                    تکمیل شده
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- User Orders -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
