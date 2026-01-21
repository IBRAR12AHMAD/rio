<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http; // Import the Http facade
use GuzzleHttp\Exception\BadResponseException;
use Log;
use Illuminate\Http\Request;

class ApiController extends Controller

{
    
    // public function studentverify(Request $request)
    // {
    //     $sapID = $request->StudentNo;
    //     $url = 'http://riphah-hanapv.riphah.edu.pk:8030/sap/opu/odata/sap/ZDU_SLCM_ST_VERIFY_RIO_SRV/ZSLCM_ST_VERIFSet?$filter=Student12%20eq%20%27' . $sapID . '%27&sap-client=300&$format=json';
    //     $user = 'SAP_MIS';
    //     $password = 'sap123';

    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
    //     curl_setopt($ch, CURLOPT_USERPWD, $user . ":" . $password);

    //     $result = curl_exec($ch);
    //     $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    //     if (curl_errno($ch)) {
    //         $error_message = curl_error($ch);
    //         curl_close($ch);

    //         if ($request->expectsJson()) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'message' => 'cURL error: ' . $error_message,
    //             ], 500);
    //         }
    //     // return redirect()->back()->with('error', 'cURL error: ' . $error_message);
    //     }

    //     curl_close($ch);

    //     if ($status_code == 200) {
    //         $obj = json_decode($result);
    //         $students = $obj->d->results ?? [];

    //         foreach ($students as $val) {
    //             $admissionDate = $this->convertSAPDate($val->Admdate);
    //             $birthDate = $this->convertSAPDate($val->Gbdat);
    
    //             $student = Student::updateOrCreate(
    //                 ['StudentNo' => $val->Student12],
    //                 [
    //                     'StObjid' => $val->StObjid,
    //                     'FirstName' => $val->Vorna,
    //                     'LastName' => $val->Nachn,
    //                     'FullName' => $val->FName,
    //                     'ScObjid' => $val->ScObjid,
    //                     'ScStext' => $val->ScStext,
    //                     'OObjid' => $val->OObjid,
    //                     'OStext' => $val->OStext,
    //                     'FObjid' => $val->FObjid,
    //                     'FStext' => $val->FStext,
    //                     'OrgObjid' => $val->OrgObjid,
    //                     'OrgStext' => $val->OrgStext,
    //                     'MidName' => $val->Midnm,
    //                     'Gender' => $val->Gender,
    //                     'BirthDate' => $birthDate,
    //                     'Cnic' => $val->Prdni,
    //                     'Nationality' => $val->Natio,
    //                     'StatusGroup' => $val->Stgrp,
    //                     'StatusGroupType' => $val->Stgrpt,
    //                     'Partner' => $val->Partner,
    //                     'Matrikel' => $val->Matrikel,
    //                     'Address' => $val->Street,
    //                     'City' => $val->City1,
    //                     'Email' => $val->SmtpAddr,
    //                     'ServiceNumber' => $val->ServNr,
    //                     'HoldType' => $val->HoldTy,
    //                     'HoldReason' => $val->Hold,
    //                     'CompanyCode' => $val->Bukrs,
    //                     'RegistrationStatus' => $val->StStatusReg,
    //                     'AttendanceStatus' => $val->StStatusAtt,
    //                     'AdmissionDate' => $admissionDate,
    //                     'SearchEmail' => $val->SmtpSrch,
    //                     'Country' => $val->Landx,
    //                     'CGPA' => $val->Cgpa,
    //                 ]
    //             );
    
    //             $existingUser = User::where('StudentNo', $val->Student12)->first();
    
    //             if (!$existingUser) {
    //                 $randomPassword = Str::random(8);
    //                 $hashedPassword = bcrypt($randomPassword);
    
    //                 $user = User::updateOrCreate(
    //                     ['StudentNo' => $val->Student12],
    //                     [
    //                     'StObjid' => $val->StObjid,
    //                     'FirstName' => $val->Vorna,
    //                     'LastName' => $val->Nachn,
    //                     'FullName' => $val->FName,
    //                     'ScObjid' => $val->ScObjid,
    //                     'ScStext' => $val->ScStext,
    //                     'OObjid' => $val->OObjid,
    //                     'OStext' => $val->OStext,
    //                     'FObjid' => $val->FObjid,
    //                     'FStext' => $val->FStext,
    //                     'OrgObjid' => $val->OrgObjid,
    //                     'OrgStext' => $val->OrgStext,
    //                     'MidName' => $val->Midnm,
    //                     'Gender' => $val->Gender,
    //                     'BirthDate' => $birthDate,
    //                     'Cnic' => $val->Prdni,
    //                     'Nationality' => $val->Natio,
    //                     'StatusGroup' => $val->Stgrp,
    //                     'StatusGroupType' => $val->Stgrpt,
    //                     'Partner' => $val->Partner,
    //                     'Matrikel' => $val->Matrikel,
    //                     'Address' => $val->Street,
    //                     'City' => $val->City1,
    //                     'Email' => $val->SmtpAddr,
    //                     'ServiceNumber' => $val->ServNr,
    //                     'HoldType' => $val->HoldTy,
    //                     'HoldReason' => $val->Hold,
    //                     'CompanyCode' => $val->Bukrs,
    //                     'RegistrationStatus' => $val->StStatusReg,
    //                     'AttendanceStatus' => $val->StStatusAtt,
    //                     'AdmissionDate' => $admissionDate,
    //                     'SearchEmail' => $val->SmtpSrch,
    //                     'Country' => $val->Landx,
    //                     'CGPA' => $val->Cgpa,
    //                     'password' => $hashedPassword,  // Store bcrypt hashed password
    //                     'org_o' => $randomPassword,  // Store original password
    //                     ]
    //                 );
    //             } else {
    //                 $user = $existingUser;
    //             }
    
    //             if ($user->StudentNo === $val->Student12 && $user->role_id !== 10) {
    //                 $user->update(['role_id' => 10]);
    //             }
    
    //             DB::table('model_has_roles')->updateOrInsert(
    //                 ['model_id' => $user->id, 'model_type' => 'App\Models\User'],
    //                 ['role_id' => 10]
    //             );
    //         }
        
    //     }
    // }

    public function studentverify(Request $request)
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
            return redirect()->back()->with('error', 'cURL error: ' . $error_message);
        }
    
        curl_close($ch);
    
        if ($status_code == 200) {
            $obj = json_decode($result);
            $students = $obj->d->results ?? [];
            if (empty($students)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Your SAP ID is not correct',
                    ], 404);
                }
                // return redirect()->back()->with('error', 'Your SAP ID is not correct');
            }
    
            foreach ($students as $val) {
                $admissionDate = $this->convertSAPDate($val->Admdate);
                $birthDate = $this->convertSAPDate($val->Gbdat);
    
                $student = Student::updateOrCreate(
                    ['StudentNo' => $val->Student12],
                    [
                        'StObjid' => $val->StObjid,
                        'FirstName' => $val->Vorna,
                        'LastName' => $val->Nachn,
                        'FullName' => $val->FName,
                        'ScObjid' => $val->ScObjid,
                        'ScStext' => $val->ScStext,
                        'OObjid' => $val->OObjid,
                        'OStext' => $val->OStext,
                        'FObjid' => $val->FObjid,
                        'FStext' => $val->FStext,
                        'OrgObjid' => $val->OrgObjid,
                        'OrgStext' => $val->OrgStext,
                        'MidName' => $val->Midnm,
                        'Gender' => $val->Gender,
                        'BirthDate' => $birthDate,
                        'Cnic' => $val->Prdni,
                        'Nationality' => $val->Natio,
                        'StatusGroup' => $val->Stgrp,
                        'StatusGroupType' => $val->Stgrpt,
                        'Partner' => $val->Partner,
                        'Matrikel' => $val->Matrikel,
                        'Address' => $val->Street,
                        'City' => $val->City1,
                        'Email' => $val->SmtpAddr,
                        'ServiceNumber' => $val->ServNr,
                        'HoldType' => $val->HoldTy,
                        'HoldReason' => $val->Hold,
                        'CompanyCode' => $val->Bukrs,
                        'RegistrationStatus' => $val->StStatusReg,
                        'AttendanceStatus' => $val->StStatusAtt,
                        'AdmissionDate' => $admissionDate,
                        'SearchEmail' => $val->SmtpSrch,
                        'Country' => $val->Landx,
                        'CGPA' => $val->Cgpa,
                    ]
                );
    
                $existingUser = User::where('StudentNo', $val->Student12)->first();
    
                if (!$existingUser) {
                    $randomPassword = Str::random(8);
                    $hashedPassword = bcrypt($randomPassword);
    
                    $user = User::updateOrCreate(
                        ['StudentNo' => $val->Student12],
                        [
                        'StObjid' => $val->StObjid,
                        'FirstName' => $val->Vorna,
                        'LastName' => $val->Nachn,
                        'FullName' => $val->FName,
                        'ScObjid' => $val->ScObjid,
                        'ScStext' => $val->ScStext,
                        'OObjid' => $val->OObjid,
                        'OStext' => $val->OStext,
                        'FObjid' => $val->FObjid,
                        'FStext' => $val->FStext,
                        'OrgObjid' => $val->OrgObjid,
                        'OrgStext' => $val->OrgStext,
                        'MidName' => $val->Midnm,
                        'Gender' => $val->Gender,
                        'BirthDate' => $birthDate,
                        'Cnic' => $val->Prdni,
                        'Nationality' => $val->Natio,
                        'StatusGroup' => $val->Stgrp,
                        'StatusGroupType' => $val->Stgrpt,
                        'Partner' => $val->Partner,
                        'Matrikel' => $val->Matrikel,
                        'Address' => $val->Street,
                        'City' => $val->City1,
                        'Email' => $val->SmtpAddr,
                        'ServiceNumber' => $val->ServNr,
                        'HoldType' => $val->HoldTy,
                        'HoldReason' => $val->Hold,
                        'CompanyCode' => $val->Bukrs,
                        'RegistrationStatus' => $val->StStatusReg,
                        'AttendanceStatus' => $val->StStatusAtt,
                        'AdmissionDate' => $admissionDate,
                        'SearchEmail' => $val->SmtpSrch,
                        'Country' => $val->Landx,
                        'CGPA' => $val->Cgpa,
                        'password' => $hashedPassword,  // Store bcrypt hashed password
                        'org_o' => $randomPassword,  // Store original password
                        ]
                    );
                } else {
                    $user = $existingUser;
                }
    
                if ($user->StudentNo === $val->Student12 && $user->role_id !== 10) {
                    $user->update(['role_id' => 10]);
                }
    
                DB::table('model_has_roles')->updateOrInsert(
                    ['model_id' => $user->id, 'model_type' => 'App\Models\User'],
                    ['role_id' => 10]
                );
            }
    
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Student data successfully processed',
                    'students' => $students,
                ], 200);
            }
    
            //return redirect()->route('studentcreatelogin')->with('success', 'Student data successfully processed');
        } else {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to fetch data from SAP API',
                    'status_code' => $status_code,
                    'response' => $result,
                ], $status_code ?: 500);
            }
    
            //return redirect()->back()->with('error', 'Failed to fetch data from SAP API. Status Code: ' . $status_code);
        }
    }

    // public function convertSAPDate($sapDate)
    // {
    //     if (preg_match('/^(\d{2})\.(\d{2})\.(\d{2})$/', $sapDate, $matches)) {
    //         $day = $matches[1];
    //         $month = $matches[2];
    //         $year = '20' . $matches[3];
    //         return $year . '-' . $month . '-' . $day;
    //     }
    //     return null;
    // }

    public function login(Request $request)
    {
        $input = $request->all();
    
        $validator = Validator::make($input, [
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
    
        $user = User::where('email', $input['email'])->first();
    
        if (!$user) {
            return response()->json(['error' => 'Email not found'], 401);
        }
    
        if (!Auth::attempt(['email' => $input['email'], 'password' => $input['password']])) {
            return response()->json(['error' => 'Incorrect password'], 401);
        }
    
        $data = Auth::user();
        $token = $data->createToken('user')->accessToken;
        return response()->json(['token' => $token], 200);
    }

}
