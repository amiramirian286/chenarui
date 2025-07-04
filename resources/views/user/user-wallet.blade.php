@extends('layout.header')
@section('page_name')
    کیف پول من
@endsection
@section('content')
    <x-breadcrumb title="کیف پول من" :category="['کیف پول من']" />
    <section class="user-dashboard-section section-b-space">
        <div class="container-fluid-lg">
            <div class="row">
                <x-user-sidebar />
                <div class="col-xxl-9 col-lg-8">
                    <button class="btn left-dashboard-show btn-animation btn-md fw-bold d-block mb-4 d-lg-none">نمایش
                        منو</button>
                    <div class="dashboard-right-sidebar">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-security" role="tabpanel"
                                aria-labelledby="pills-security-tab">
                                <div class="dashboard-privacy">
                                    <div class="title">
                                        <h2>کیف پول من</h2>
                                        <h3 class="mt-2">مبلغ فعلی کیف پول شما:
                                            <span>{{ number_format(Auth::user()->wallet) }} تومان</span>
                                        </h3>
                                    </div>
                                    <x-msg-handle/>
                                    <div class="dashboard-bg-box">
                                        <div class="dashboard-title mb-4">
                                            <h3>شارژ کیف پول
                                            </h3>
                                        </div>

                                        <form action="{{ route('user.wallet-charge-request') }}" method="post">
                                            @csrf
                                            <div class="row">

                                                <div class="col-lg-6">
                                                    @foreach($wallet_price as $pri)
                                                        <div class="privacy-box">
                                                            <div
                                                                class="form-check custom-form-check custom-form-check-2 d-flex align-items-center">
                                                                <input onchange="select_price({{$pri->price}})" class="form-check-input"
                                                                    type="radio" id="pri-{{ $pri->id }}" name="up_wallet">
                                                                <label class="form-check-label ms-2" for="pri-{{ $pri->id }}">مبلغ
                                                                    {{ number_format($pri->price) }} تومان</label>
                                                            </div>
                                                        </div>
                                                    @endforeach


                                                </div>
                                                <div class="col-lg-6" style="display: flex; flex-direction: column;">
                                                    <label class="mb-2">مبلغ شارژ (تومان)</label>
                                                    <input type="number" id="mainUpWallet" required name="wallet"
                                                        min="10000" max="100000000" placeholder="مبلغ را وارد نمائید"
                                                        style="border: none; background: #f8f8f8; padding: 15px; border-radius: 49px; width: 50%; box-shadow: 1px 1px 3px #00000026;"
                                                        oninvalid="setCustomValidity('حداقل مبلغ شارژ 10,000 تومان می‌باشد.'); document.getElementById('invalid1').style.display='block' "
                                                        oninput="setCustomValidity('')" />
                                                    <!-- <span class="invalids" id="invalid1" style="color:red">لطفا این فیلد
                                                                    را تکمیل کنید</span> -->
                                                    <button class="btn theme-bg-color btn-md fw-bold mt-4 text-white">تایید
                                                        و پرداخت</button>
                                                </div>

                                            </div>
                                        </form>

                                    </div>

                                    <div class="dashboard-bg-box">
                                        <div class="dashboard-title mb-4"
                                            style="display: flex;justify-content: space-between;">
                                            <h3>استرداد موجودی کیف پول</h3>

                                            <a href="{{ route('user.user-withdraw') }}">
                                                <button class="btn btn-info"
                                                    style="padding:5px 15px;background: #ffeb3bad;font-size: 14px;">تاریخچه
                                                    درخواست‌ها</button>
                                            </a>
                                        </div>

                                        <form action="{{ route('user.withdraw') }}" method="post">
                                            @csrf
                                            <div class="row">

                                                <div class="col-lg-12" style="display: flex; flex-direction: column;">
                                                    <label class="mb-2">مبلغ درخواستی از کیف پول به تومان</label>
                                                    <input type="number" id="mainUpWallet" required name="price"
                                                        min="50000" placeholder="مبلغ را وارد نمائید"
                                                        style="border: none; background: #f8f8f8; padding: 15px; border-radius: 49px; width: 50%; box-shadow: 1px 1px 3px #00000026;"
                                                        oninvalid="setCustomValidity('حداقل مبلغ جهت استرداد از کیف پول 50,000 تومان می‌باشد.'); document.getElementById('invalid2').style.display='block' "
                                                        oninput="setCustomValidity('')" />
                                                    <!-- <span class="invalids" id="invalid2" style="color:red">لطفا این فیلد را تکمیل کنید (حداقل مبلغ قابل قبول 5,000 تومان می‌باشد)</span> -->

                                                    <button name="subm" type="submit"
                                                        class="btn theme-bg-color btn-md fw-bold mt-4 text-white">تایید
                                                        و ارسال</button>
                                                </div>

                                            </div>
                                        </form>


                                    </div>

                                    <div class="dashboard-bg-box">
                                        <div class="dashboard-title mb-4">
                                            <h3>تاریخچه تراکنش ها</h3>
                                        </div>
                                        <div class="order-tab dashboard-bg-box">
                                            <div class="table-responsive">
                                                <table class="table order-table">
                                                    <thead>
                                                        <tr>
                                                            <th>نوع سرویس</th>
                                                            <th>هزینه پرداخت شده</th>
                                                            <th>زمان پرداخت</th>
                                                            <th>کد پیگیری</th>
                                                            <th>وضعیت</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @foreach (Auth::user()->transactions as $transaction)
                                                            <tr>
                                                                <td class="border-b">
                                                                    <div class="font-medium whitespace-no-wrap">
                                                                        @if ($transaction->type == 1)
                                                                            شارژ کیف پول
                                                                        @elseif($transaction->type == 2)
                                                                            پرداخت سفارش از کیف پول
                                                                        @elseif($transaction->type == 3)
                                                                            پرداخت سفارش از درگاه بانکی
                                                                        @elseif($transaction->type == 4)
                                                                            عودت وجه توسط  مدیریت
                                                                        @elseif($transaction->type == 5)
                                                                            شارژ کیف پول توسط  مدیریت
                                                                        @elseif($transaction->type == 6)
                                                                           کاهش موجودی کیف پول توسط مدیریت
                                                                        @endif

                                                                    </div>
                                                                </td>
                                                                <td class="border-b">
                                                                    {{ number_format($transaction->price) }} تومان
                                                                </td>
                                                                <td class="text-center border-b">
                                                                    {{ \Morilog\Jalali\CalendarUtils::strftime('Y-m-d', strtotime($transaction->created_at)) }}
                                                                </td>
                                                                <td class="w-40 border-b">
                                                                    @if (!is_null($transaction->referenceId) && !empty($transaction->referenceId))
                                                                        {{ $transaction->referenceId }}
                                                                    @else
                                                                        ID: {{ $transaction->id }}
                                                                    @endif
                                                                </td>
                                                                <td class="w-40 border-b text-theme-9">
                                                                    @if ($transaction->status == 100)
                                                                        پرداخت موفق
                                                                    @elseif($transaction->status == -200)
                                                                        پرداخت ناموفق
                                                                    @else
                                                                        نامشخص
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function select_price(pri) {
            $('#mainUpWallet').val(pri);
        }
    </script>
@endsection
