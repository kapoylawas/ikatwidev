<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Exception;
use Illuminate\Http\Request;

class CallbackController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $duitkuConfig = new \Duitku\Config(config('duitku.merchant_key'), config('duitku.merchant_code'));
        // true for sandbox mode, false for production mode
        $duitkuConfig->setSandboxMode(config('duitku.sandbox_mode'));
        // set sanitizer (default : true)
        $duitkuConfig->setSanitizedMode(true);
        // set log parameter (default : true)
        $duitkuConfig->setDuitkuLogs(false);

        try {
            $callback = \Duitku\Api::callback($duitkuConfig);

            header('Content-Type: application/json');
            $notif = json_decode($callback);

            //get transaction
            $transaction = Transaction::where('invoice', $notif->merchantOrderId)->first();

            if (!$transaction) {
                \Log::warning('Callback Duitku untuk invoice tidak dikenal: ' . ($notif->merchantOrderId ?? '-'));
                return;
            }

            if ($notif->resultCode == "00") {

                // Success: idempotent, juga membatalkan UNPAID lain untuk tahun yang sama
                $transaction->markPaid();

            } else if ($transaction->status !== 'PAID') {
                // Transaksi yang sudah PAID tidak boleh diturunkan oleh callback gagal/susulan
                if ($notif->resultCode == "01") {
                    $transaction->status = 'UNPAID';
                    $transaction->save();
                } else if ($notif->resultCode == "02") {
                    $transaction->status = 'CANCELLED';
                    $transaction->save();
                }
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo $e->getMessage();
        }
    }
}
