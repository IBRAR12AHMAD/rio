<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SapverifyController extends Controller
{
    public function verify(Request $request)
    {
        $sapID = $request->StudentNo;
        $url = 'http://riphah-hanapv.riphah.edu.pk:8030/sap/opu/odata/sap/ZDU_SLCM_ST_VERIFY_RIO_SRV/ZSLCM_ST_VERIFSet?$filter=Student12%20eq%20%27' . $sapID . '%27&sap-client=300&$format=json';
        $user = 'SAP_MIS';
        $password = 'sap123';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
        curl_setopt($ch, CURLOPT_USERPWD, $user . ":" . $password);

        $result = curl_exec($ch);
        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error_message = curl_error($ch);
            curl_close($ch);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'cURL error: ' . $error_message,
                ], 500);
            }
        // return redirect()->back()->with('error', 'cURL error: ' . $error_message);
        }

        curl_close($ch);

        if ($status_code == 200) {
            $obj = json_decode($result);
            $students = $obj->d->results ?? [];
        //dd($students);
        // print_r($result);
        // exit();
        return $result;
        }
    }
}
