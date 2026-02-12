<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Clickpaysa\Laravel_package\Facades\paypage;

class PaymentController extends Controller
{

    public function create()
    {
        return view('pages.payment.index');
    }
    public function store(Request $request, Candidate $candidate)
    {
        // $client = new Client();

        // $response = $client->post('https://secure.clickpay.com.sa/payment/request', [
        //     'headers' => [
        //         'authorization' => config('clickpay.server_key'),
        //         'content-type'  => 'application/json'
        //     ],
        //     'json' => [
        //         "profile_id" =>  config('clickpay.profile_id'),
        //         "tran_type" =>  "sale",
        //         "tran_class" =>  "ecom",
        //         "cart_id" => "4244b9fd-c7e9-4f16-8d3c-4fe7bf6c48ca",
        //         "cart_description" =>  "Dummy Order 35925502061445345",
        //         "cart_currency" =>  "SAR",
        //         "cart_amount" =>  350.00,
        //         "callback" =>  route('pay.callback'),
        //         "return" =>  route('pay.return')
        //     ]
        // ]);

        // $data = json_decode($response->getBody(), true);
        // return redirect($data['redirect_url']);


        $pay = paypage::sendPaymentCode('all')
            ->sendTransaction('sale')
            ->sendCart(10, 350, 'test')
            ->sendCustomerDetails(
                $candidate->name,
                $candidate->email,
                $candidate->phone,
                'Riyadh',
                'Riyadh',
                'Riyadh',
                'SA',
                '1234',
                request()->ip()
            )
            ->sendURLs(route('pay.callback'), route('pay.return'))
            ->sendShippingDetails(true)
            ->sendLanguage('en')
            ->create_pay_page();
        return $pay;
    }

    public function callback()
    {
        return 'here is the callback method';
    }

    public function page()
    {
        return 'here is the return page';
    }
}
