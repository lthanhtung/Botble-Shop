@php
    use Botble\ProductManager\Cart\Cart;
    $cartItems = Cart::content();
@endphp

<div class="ps-checkout pt-40 pb-40">
    <div class="container">
        <h1 class="text-center mb-4">{{ __('Thanh toán') }}</h1>

        {{-- THÔNG BÁO --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('public.checkout.store') }}">
            @csrf

            <div class="row">

                {{-- LEFT --}}
                <div class="col-lg-7">
                    <div class="ps-form--checkout">
                        <h3>{{ __('Thông tin thanh toán') }}</h3>

                        <div class="form-group">
                            <label>Họ và tên *</label>
                            <input class="form-control" type="text" name="name" required>
                        </div>

                        <div class="form-group">
                            <label>Email *</label>
                            <input class="form-control" type="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label>Số điện thoại *</label>
                            <input class="form-control" type="text" name="phone" required>
                        </div>

                        <div class="form-group">
                            <label>Địa chỉ *</label>
                            <input class="form-control" type="text" name="address" required>
                        </div>

                        <div class="form-group">
                            <label>Ghi chú</label>
                            <textarea class="form-control" name="note"></textarea>
                        </div>
                    </div>
                </div>

                {{-- RIGHT --}}
                <div class="col-lg-5">
                    <div class="ps-block--checkout-order">
                        <h3>Đơn hàng</h3>

                        <table class="table">
                            <tbody>
                                @foreach ($cartItems as $item)
                                    <tr>
                                        <td>{{ $item['name'] }} x {{ $item['qty'] }}</td>
                                        <td class="text-end">
                                            {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}₫
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th>Tổng cộng</th>
                                    <th class="text-end">
                                        {{ number_format(Cart::total(), 0, ',', '.') }}₫
                                    </th>
                                </tr>
                            </tbody>
                        </table>

                        {{-- PHƯƠNG THỨC THANH TOÁN --}}
                        <div class="ps-payment-methods mt-4">
                            <h4>Phương thức thanh toán</h4>

                            <div class="form-group">
                                <label>
                                    <input type="radio" name="payment_method" value="cod" checked>
                                    Thanh toán khi nhận hàng (COD)
                                </label>
                            </div>

                            <div class="form-group">
                                <label>
                                    <input type="radio" name="payment_method" value="bank_transfer">
                                    Chuyển khoản ngân hàng
                                </label>
                            </div>

                            <div class="form-group">
                                <label>
                                    <input type="radio" name="payment_method" value="vnpay">
                                    Thanh toán qua Momo / VNPAY
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="ps-btn ps-btn--fullwidth mt-3">
                            Đặt hàng
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
