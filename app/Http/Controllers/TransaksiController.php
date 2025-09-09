<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Snap;

class TransaksiController extends Controller
{
    public function index(){
        return view('home.index');
    }

    public function snap_midtrans($req){
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;

        $total = $req->days*15000;
        $Ppn = ($total*0.10);
        $totalWithPpn = $Ppn+$total;
        // dd($req,$total,$totalWithPpn);

        $transactionDetails = [
            'order_id'      => rand(),
            'gross_amount'  => $totalWithPpn,
        ];

        $customerDetails = [
            'first_name' => $req->first_name,
            'last_name'  => $req->last_name,
            'email'      => $req->email,
            'phone'      => $req->phone,
            // opsional, bagus untuk mengisi detail:
            'billing_address' => [
                'first_name'  => $req->first_name,
                'last_name'   => $req->last_name,
                'address'     => $req->email,
                'city'        => '',
                'postal_code' => '',
                'phone'       => $req->phone,
                'country_code'=> 'IDN',
            ],
        ];

        $itemDetails = [
            [
                'id'       => '1',
                'price'    => 15000,
                'quantity' => $req->days,
                'name'     => 'Hari Berlangganan Kelas', // ini yang ditampilkan di Order details
            ],
            [
                'id'       => '2',
                'price'    => $Ppn,
                'quantity' => 1,
                'name'     => 'PPN 10%', // ini yang ditampilkan di Order details
            ]
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'item_details'       => $itemDetails,
            'customer_details'    => $customerDetails,
        ];
        
        try {
            $snapToken = Snap::getSnapToken($params);

            return view('validation.index', 
            compact('snapToken','transactionDetails','customerDetails','itemDetails'));
        } catch (\Throwable $e) {
            // Tampilkan error yang jelas saat dev; log di production
            report($e);
            return back()->withErrors('Gagal membuat Snap Token: ' . $e->getMessage());
        }
    }

    public function store(Request $req){
        return $this->snap_midtrans($req);
    }

    public function payment_done(){
        return view('thankyou.index');
    }
}
