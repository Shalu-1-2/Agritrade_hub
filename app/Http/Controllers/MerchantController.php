<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AddProduct;
use App\Models\ProductCategory;
use App\Models\Orders;
use App\Models\Payment;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class MerchantController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    private function checkAuth()
    {
        return session()->has('loggedInMerchant');
    }

    public function ShowMerchantDashboard(Request $request)
    {
        if (!$this->checkAuth()) {
            return redirect('/MerchantLogin');
        }

        $category = $request->query('category');
        if (!empty($category)) {
            $productList = AddProduct::with('farmer')
                ->where('category', $category)
                ->where('status', 'AVAILABLE')
                ->get();
        } else {
            $productList = AddProduct::with('farmer')->get();
        }

        $categories = ProductCategory::all();
        return view('Merchant.MerchantDashboard', compact('productList', 'categories'));
    }

    public function ShowMyOrder()
    {
        if (!$this->checkAuth()) {
            return redirect('/MerchantLogin');
        }
        $merchant = session('loggedInMerchant');
        $orderList = Orders::with(['farmer', 'merchant'])->where('merchant_id', $merchant->id)->get();
        return view('Merchant.MyOrder', compact('orderList'));
    }

    public function ShowBuyProduct(Request $request)
    {
        if (!$this->checkAuth()) {
            return redirect('/MerchantLogin')->with('error', 'Session Expired ⚠️');
        }

        $id = $request->query('id') ?? $request->input('id');
        $product = AddProduct::with('farmer')->findOrFail($id);
        $razorpayKeyId = 'rzp_live_Io1s9ctQtD0G1b';

        return view('Merchant.BuyProduct', compact('product', 'razorpayKeyId'));
    }

    public function createRazorpayOrder(Request $request)
    {
        $data = [];
        try {
            $productId = $request->query('productId');
            $quantity = (int) $request->query('quantity', 1);

            $product = AddProduct::findOrFail($productId);
            $amount = (int) ($product->price_per_unit * $quantity);

            $razorOrder = $this->paymentService->createRazorpayOrder($amount);

            $data = [
                'orderId' => $razorOrder->id ?? ('order_' . time()),
                'razorpayKeyId' => 'rzp_live_Io1s9ctQtD0G1b',
                'amount' => $amount * 100, // In paise
                'currency' => 'INR',
            ];
        } catch (\Exception $e) {
            $data['error'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function verifyPayment(Request $request)
    {
        try {
            $merchant = session('loggedInMerchant');
            $productId = $request->input('productId');
            $quantity = (int) ($request->input('buyQuantity') ?? 1);
            $paymentId = $request->input('paymentId');
            $orderId = $request->input('orderId');
            $signature = $request->input('signature');

            $product = AddProduct::with('farmer')->findOrFail($productId);

            // Save Order
            $order = new Orders();
            $order->product_name = $product->product_name;
            $order->price_per_unit = $product->price_per_unit;
            $order->quantity = $quantity;
            $order->farmer_id = $product->farmer_id;
            $order->merchant_id = $merchant->id;
            $order->oder_status = 'CONFIRMED';
            $order->order_date = Carbon::now();
            $order->save();

            // Save Payment
            $transactionId = round(microtime(true) * 1000);
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->transaction_id = $transactionId;
            $payment->pay_id = $paymentId;
            $payment->amount = $product->price_per_unit * $quantity;
            $payment->payment_mode = 'Online';
            $payment->payment_date = Carbon::now();
            $payment->save();

            // Update Product Quantity
            $remainingQty = $product->quantity - $quantity;
            if ($remainingQty <= 0) {
                $remainingQty = 0;
                $product->status = 'OUT_OF_STOCK';
            }
            $product->quantity = $remainingQty;
            $product->save();

            return redirect('/Merchant/BuyProduct?id=' . $productId)
                ->with('msg', true)
                ->with('transactionId', $transactionId)
                ->with('quantity', $quantity);
        } catch (\Exception $e) {
            return redirect('/Merchant/BuyProduct?id=' . ($request->input('productId') ?? ''))
                ->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    public function ShowChangePassword()
    {
        if (!$this->checkAuth()) {
            return redirect('/MerchantLogin');
        }
        return view('Merchant.ChangePassword');
    }

    public function ChangePassword(Request $request)
    {
        try {
            $oldPass = $request->input('oldPassword');
            $newPass = $request->input('newPassword');
            $confirmPass = $request->input('confirmPassword');

            if ($newPass !== $confirmPass) {
                return redirect('/Merchant/ChangePassword')->with('msg', 'New Password and Confirm Password are not same!!');
            }

            $merchant = session('loggedInMerchant');
            $merchantUser = User::find($merchant->id);

            if ($merchantUser && ($oldPass === $merchantUser->password || Hash::check($oldPass, $merchantUser->password))) {
                $merchantUser->password = $confirmPass;
                $merchantUser->save();
                session()->forget('loggedInMerchant');
                return redirect('/MerchantLogin')->with('msg', 'Password Successfully Changed!!');
            } else {
                return redirect('/Merchant/ChangePassword')->with('msg', 'Invalid Old Password!!');
            }
        } catch (\Exception $e) {
            return redirect('/Merchant/ChangePassword')->with('msg', 'Error : ' . $e->getMessage());
        }
    }

    public function logout()
    {
        session()->forget('loggedInMerchant');
        return redirect('/MerchantLogin')->with('msg', 'Logged out successfully!!');
    }
}
