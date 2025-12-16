<?php

namespace Botble\ProductManager\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Botble\ProductManager\Cart\Cart;
use Botble\Theme\Facades\Theme as FacadesTheme;
use Theme;

class CheckOutController extends BaseController
{
    /**
     * Hiển thị trang checkout
     */
    public function index()
    {
        return FacadesTheme::scope('ecommerce.checkout')->render();
    }

    /**
     * Xử lý đặt hàng
     */
    public function store(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email',
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string',
            'payment_method' => 'required|string',
        ]);

        // Test dữ liệu (bỏ khi làm thật)
        // dd($request->all());

        $cartItems = Cart::content();
        $total     = Cart::total();

        /**
         * TODO:
         * - Tạo bảng orders
         * - Lưu đơn hàng
         * - Lưu order_items
         */

        // Ví dụ xử lý payment
        if ($request->payment_method === 'cod') {
            // Thanh toán COD
        }

        if ($request->payment_method === 'vnpay') {
            return $this->momo_payment($request);
        }

        // Xóa giỏ hàng sau khi đặt
        Cart::destroy();

        return redirect()
            ->route('public.checkout')
            ->with('success', 'Đặt hàng thành công!');
    }

    public function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data)
            )
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        //execute post
        $result = curl_exec($ch);
        //close connection
        curl_close($ch);
        return $result;
    }

    public function momo_payment(Request $request)
    {
        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";

        $partnerCode = 'MOMOBKUN20180529';
        $accessKey = 'klm05TvNBzhg7h7j';
        $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';

        $orderInfo = "Thanh toán qua MoMo";
        $total  = Cart::total();
        // $amount = (int) str_replace([',', '.'], '', $total);
        $amount = (int)$total;
        $orderId = time() . "";
        // $redirectUrl = "http://127.0.0.1:8000/checkout";
        $redirectUrl = route('payment.momo.return'); // Này dùng route để có thể in ra thông báo thành công hoặc thất bại

        $ipnUrl = "http://127.0.0.1:8000/checkout";
        $extraData = "";

        $requestId = time() . "";
        $requestType = "payWithATM";


        $rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&partnerCode=" . $partnerCode . "&redirectUrl=" . $redirectUrl . "&requestId=" . $requestId . "&requestType=" . $requestType;
        $signature = hash_hmac("sha256", $rawHash, $secretKey);


        $data = array(
            'partnerCode' => $partnerCode,
            'partnerName' => "Test",
            "storeId" => "MomoTestStore",
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature
        );
        $result = $this->execPostRequest($endpoint, json_encode($data));
        $jsonResult = json_decode($result, true);  // decode json

        return redirect()->to($jsonResult['payUrl']);
    }

    public function momoReturn(Request $request)
    {
        // resultCode = 0 là thành công
        if ($request->get('resultCode') == 0) {
            // TODO: update order paid

            Cart::destroy();

            return redirect()
                ->route('public.checkout')
                ->with('success', 'Thanh toán MoMo thành công 🎉');
        }

        return redirect()
            ->route('public.checkout')
            ->with('error', 'Thanh toán MoMo thất bại!');
    }
}
