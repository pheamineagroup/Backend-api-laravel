<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Payment;

use KHQR\BakongKHQR;
use KHQR\Helpers\KHQRData;
use KHQR\Models\IndividualInfo;

class CheckoutController extends Controller
{
    /**
     * 🧾 Generate Bakong QR
     */
    public function checkout($id)
    {
        $product = Product::findOrFail($id);

        $merchant = new IndividualInfo(
            bakongAccountID: (string) env('BAKONG_ACCOUNT_ID', 'minea_phea1@bkrt'),
            merchantName: (string) env('BAKONG_MERCHANT_NAME', 'MINEA PHEA'),
            merchantCity: 'Phnom Penh',
            currency: KHQRData::CURRENCY_USD,
            amount: $product->price
        );

        $qr = BakongKHQR::generateIndividual($merchant);

        $payment = Payment::create([
            'payable_type' => Product::class,
            'payable_id'   => $product->id,
            'amount'       => $product->price,
            'method'       => 'Bakong',
            'status'       => 'pending',
            'reference_no' => $qr->data['md5'],
        ]);

        return view('products.checkout', [
            'product' => $product,
            'qr'      => $qr->data['qr'],
            'md5'     => $qr->data['md5'],
            'payment' => $payment
        ]);
    }
}