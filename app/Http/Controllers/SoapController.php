<?php

namespace App\Http\Controllers;

use App\Soap\BarangService;
use Illuminate\Http\Request;

class SoapController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SOAP SERVER
    |--------------------------------------------------------------------------
    */

    public function server(Request $request)
    {
    /*
    |--------------------------------------------------------------------------
    | Jika dibuka dari Browser (GET)
    |--------------------------------------------------------------------------
    */

        if ($request->isMethod('get')) {

        return view('soap.server');

        }

    /*
    |--------------------------------------------------------------------------
    | Jika dipanggil oleh SOAP Client (POST)
    |--------------------------------------------------------------------------
    */

        $server = new \SoapServer(
            null,
            [
                'uri' => 'http://sibarang.test/soap/server'
            ]
        );

        $server->setObject(new \App\Soap\BarangService());

        header('Content-Type: text/xml; charset=utf-8');

        $server->handle();

        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | SOAP CLIENT
    |--------------------------------------------------------------------------
    */

    public function client()
    {
        try {

            $client = new \SoapClient(
                null,
                [
                    'location'   => 'http://sibarang.test/soap/server',
                    'uri'        => 'http://sibarang.test/soap/server',
                    'trace'      => true,
                    'exceptions' => true
                ]
            );

            $barang = $client->__soapCall('getSemuaBarang', []);

            return view('soap.client', compact('barang'));

        } catch (\Exception $e) {

            return view('soap.client', [
                'barang' => [],
                'error'  => $e->getMessage()
            ]);

        }
    }
}