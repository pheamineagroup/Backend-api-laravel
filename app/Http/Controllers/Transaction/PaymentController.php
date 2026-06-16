<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Models\Payment;
use App\Models\Sale;
use KHQR\BakongKHQR;

class PaymentController extends Controller
{
    /**
     * 🔍 Verify Bakong Transaction
     */
    public function verifyTransaction(Request $request): JsonResponse
    {
        $request->validate([
            'md5' => 'required|string',
        ]);

        try {

            $bakong = new BakongKHQR(env('BAKONG_TOKEN'));
            $result = $bakong->checkTransactionByMD5($request->md5);

            if (
                isset($result['data']['status']) &&
                $result['data']['status'] === 'SUCCESS'
            ) {

                $payment = Payment::where('reference_no', $request->md5)->first();

                if ($payment) {

                    $payment->update(['status' => 'paid']);

                    if ($payment->payable_type === Sale::class) {
                        Sale::find($payment->payable_id)?->update([
                            'status' => 'completed'
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'data' => $result
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}