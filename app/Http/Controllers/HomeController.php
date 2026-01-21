<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\news;
use App\Models\program;
use App\Models\inboundprogram;
use App\Models\Student;
use App\Models\signeduniversities;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Biscolab\ReCaptcha\Facades\ReCaptcha;
use Illuminate\Support\Facades\Session;
use App\Mail\StudentCredentials;

use Illuminate\Support\Facades\RateLimiter;


class HomeController extends Controller
{
    public function home(Request $request)
    {
        return view('home');
    }
    /////////////////////////  ALL USER/ADMIN/SUPER ADMIN LOGGEDIN FUNCTION ///////////
    public function index()
    {
        return view('auth.studentsapid');
    }
    public function forentend()
    {
        $news = news::where('status', 1)->latest()->get()->groupBy('category');
        $newsCounts = news::where('status', 1)->selectRaw('category, COUNT(*) as count')->groupBy('category')->pluck('count', 'category')->toArray();
        $partnerunilogo = signeduniversities::where('status', 1)->get();
        return view('auth.landingpage', compact('partnerunilogo', 'news','newsCounts'));
    }
    public function ShowAllNews()
    {
        $allnews = news::orderBy('publish_date', 'desc')->get()->groupBy('category');
        $categories = ['university', 'hec', 'scholarships', 'events'];
        $news = news::where('status', 1)->latest()->get()->groupBy('category');

        $newsCounts['university']   = news::where('category', 'university')->count();
        $newsCounts['hec']          = news::where('category', 'hec')->count();
        $newsCounts['scholarship'] = news::where('category', 'scholarship')->count();
        $newsCounts['events']       = news::where('category', 'events')->count();

        return view('auth.showallnews', compact('allnews','news','categories', 'newsCounts'));
    }
    public function showDetail($action_url, $unique_id)
    {
        $newsdetails = news::where('action_url', $action_url)->where('unique_id', $unique_id)->where('status', 1)->firstOrFail();
        return view('auth.newsdetail', compact('newsdetails'));
    }

    public function privicyLink()
    {
        return view('auth.privacy-policy');
    }

    public function userlogin(Request $request)
    {  
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'g-recaptcha-response' => ['required'],
        ], [
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification.',
        ]);
    
        $recaptchaResponse = $request->input('g-recaptcha-response');
        $recaptchaSecret = env('NOCAPTCHA_SECRET');
      
         $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecret,
            'response' => $recaptchaResponse,
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'The provided email is not registered.');
        }
        if (!$user->employee_id) {
            return back()->with(
                'error',
                'Students are not allowed to login here. Please click the below link to login as a student.'
            );
        }
        if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
             return back()->with('error', 'The email format is invalid.');
        }
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->with('error', 'The provided password is incorrect for this email.');
        }
        if (Auth::check()) {
            Session::put('user', $user);
            return redirect()->route('home')->with('success', 'You have successfully logged in.');
        }
        return redirect()->route('logoutuser');
    }

    // public function userlogin(Request $request)
    // {
    //     $request->validate([
    //         'email' => ['required', 'email'],
    //         'password' => ['required'],
    //     ]);
    //     $user = User::where('email', $request->email)->first();
    //     if (!$user) {
    //         return back()->with('error', 'The provided email is not registered.');
    //     }
    //     if (!$user->employee_id) {
    //         return back()->with(
    //             'error',
    //             'Students are not allowed to login here. Please click the below link to login as a student.'
    //         );
    //     }
    //     if (!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
    //         return back()->with('error', 'The email format is invalid.');
    //     }
    //     if (!Auth::attempt($request->only('email', 'password'))) {
    //         return back()->with('error', 'The provided password is incorrect for this email.');
    //     }
    //     if (Auth::check()) {
    //         return redirect()->route('home')->with('success', 'You have successfully logged in.');
    //     }
    //     return redirect()->route('logoutuser');
    // }

    ///////////////////////////////////////////////  ONLY STUDENTS THAT REGISTERED WITH SAP ID ARE LOGGED IN HERE //////////////////////////////
    public function studentcreatelogin()
    {
        return view('auth.studentcreatelogin');
    }

    public function studentlogin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'g-recaptcha-response' => ['required'],
        ], [
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA verification.',
        ]);
    
        $recaptchaResponse = $request->input('g-recaptcha-response');
        $recaptchaSecret = env('NOCAPTCHA_SECRET');
      
         $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecret,
            'response' => $recaptchaResponse,
        ]);
        
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with([
                'error' => 'This email is not registered. Please verify your SAP ID before login.',
                'error_type' => 'unregistered_email',
            ]);
        }
        if (!$user->StudentNo) {
            return back()->with('error', 'Only SAP registered students are allowed to log in here.');
        }
        if ($user->email !== $request->email) {
            return back()->with('error', 'The provided email does not match the registered StudentNo.');
        }
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->with('error', 'The provided password is incorrect.');
        }
        if (Auth::check()) {
            return redirect()->route('home')->with('success', 'You have successfully logged in.');
        }
        return redirect()->route('logoutuser');
    }

    ///////////////////////////////////////////// SAP API FOR VERIFIED SAP ID //////////////////////////
    // public function getStudentDataFromSAP(Request $request)
    // {
      
    //     $sapID = $request->StudentNo;
    //     $url = 'http://172.29.97.200:8030/sap/opu/odata/sap/ZDU_SLCM_ST_VERIFY_RIO_SRV/ZSLCM_ST_VERIFSet?$filter=Student12%20eq%20%27' . $sapID . '%27&sap-client=300&$format=json';
    //     $user = 'SAP_MIS';
    //     $password = 'sap123';
     
    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_TIMEOUT, 10000);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    //     curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
    //     curl_setopt($ch, CURLOPT_USERPWD, $user . ":" . $password);
    
    //     $result = curl_exec($ch);
    //     $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    //     curl_close($ch);
    //     // echo '<pre>';
    //     // print_r($result);
    //     // exit;
    //     if ($status_code == 200) {
    //         $obj = json_decode($result);
    //         $students = $obj->d->results;
         
    //         if (empty($students)) {
    //             return back()->with('error', 'Your SAP ID is not correct');
    //         }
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
    //                     'Gender' => $val->Gesch,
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
    //                 // $randomPassword = Str::random(8);
    //                 // $hashedPassword = bcrypt($randomPassword);
    //                 $hashedPassword = 'password';
    //                 $user = User::updateOrCreate(
    //                     ['StudentNo' => $val->Student12],
    //                     [
    //                         'StObjid' => $val->StObjid,
    //                         'FirstName' => $val->Vorna,
    //                         'LastName' => $val->Nachn,
    //                         'FullName' => $val->FName,
    //                         'ScObjid' => $val->ScObjid,
    //                         'ScStext' => $val->ScStext,
    //                         'OObjid' => $val->OObjid,
    //                         'OStext' => $val->OStext,
    //                         'FObjid' => $val->FObjid,
    //                         'FStext' => $val->FStext,
    //                         'OrgObjid' => $val->OrgObjid,
    //                         'OrgStext' => $val->OrgStext,
    //                         'MidName' => $val->Midnm,
    //                         'Gender' => $val->Gesch,
    //                         'BirthDate' => $birthDate,
    //                         'Cnic' => $val->Prdni,
    //                         'Nationality' => $val->Natio,
    //                         'StatusGroup' => $val->Stgrp,
    //                         'StatusGroupType' => $val->Stgrpt,
    //                         'Partner' => $val->Partner,
    //                         'Matrikel' => $val->Matrikel,
    //                         'Address' => $val->Street,
    //                         'City' => $val->City1,
    //                         'Email' => $val->SmtpAddr,
    //                         'ServiceNumber' => $val->ServNr,
    //                         'HoldType' => $val->HoldTy,
    //                         'HoldReason' => $val->Hold,
    //                         'CompanyCode' => $val->Bukrs,
    //                         'RegistrationStatus' => $val->StStatusReg,
    //                         'AttendanceStatus' => $val->StStatusAtt,
    //                         'AdmissionDate' => $admissionDate,
    //                         'SearchEmail' => $val->SmtpSrch,
    //                         'Country' => $val->Landx,
    //                         'CGPA' => $val->Cgpa,
    //                         'password' => $hashedPassword,
    //                         'org_o' => $hashedPassword,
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
    
    //         return redirect()->route('studentcreatelogin')->with('success', 'Student data successfully processed');
    //     } else {
    //         return back()->with('error', 'Your SAP ID is not correct');
    //     }
    // }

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


    public function getStudentDataFromSAP(Request $request)
    {
        $sapID = $request->StudentNo;
        $url = 'http://172.29.97.200:8030/sap/opu/odata/sap/ZDU_SLCM_ST_VERIFY_RIO_SRV/ZSLCM_ST_VERIFSet?$filter=Student12%20eq%20%27' . $sapID . '%27&sap-client=300&$format=json';
        $sapUser = 'SAP_MIS';
        $sapPassword = 'sap123';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10000);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
        curl_setopt($ch, CURLOPT_USERPWD, $sapUser . ":" . $sapPassword);

        $result = curl_exec($ch);
        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status_code == 200) {
            $obj = json_decode($result);
            $students = $obj->d->results;

            if (empty($students)) {
                return back()->with('error', 'Your SAP ID is not correct');
            }

            foreach ($students as $val) {
                $admissionDate = $this->convertSAPDate($val->Admdate);
                $birthDate = $this->convertSAPDate($val->Gbdat);

                Student::updateOrCreate(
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
                        'Gender' => $val->Gesch,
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

                if ($existingUser) {
                    return back()->with('error', 'This Sap Id Student already login.');
                }

                $plainPassword = Str::random(8);
                $hashedPassword = Hash::make($plainPassword);

                $user = User::create([
                    'StudentNo' => $val->Student12,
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
                    'Gender' => $val->Gesch,
                    'BirthDate' => $birthDate,
                    'Cnic' => $val->Prdni,
                    'Nationality' => $val->Natio,
                    'StatusGroup' => $val->Stgrp,
                    'StatusGroupType' => $val->Stgrpt,
                    'Partner' => $val->Partner,
                    'Matrikel' => $val->Matrikel,
                    'Address' => $val->Street,
                    'City' => $val->City1,
                    'email' => $val->SmtpAddr,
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
                    'password' => $hashedPassword,
                    'role_id' => 10,
                ]);

                DB::table('model_has_roles')->updateOrInsert(
                    ['model_id' => $user->id, 'model_type' => 'App\Models\User'],
                    ['role_id' => 10]
                );

                if (!empty($val->SmtpAddr)) {
                    Mail::to($val->SmtpAddr)->send(new StudentCredentials($user, $plainPassword));
                }
            }

            return redirect()->route('studentcreatelogin')->with('success', 'Student data successfully processed. Credentials sent via email.');
        } else {
            return back()->with('error', 'Your SAP ID is not correct');
        }
    }

    public function convertSAPDate($sapDate)
    {
        if (preg_match('/^(\d{2})\.(\d{2})\.(\d{2})$/', $sapDate, $matches)) {
            $day = $matches[1];
            $month = $matches[2];
            $year = '20' . $matches[3];
            return $year . '-' . $month . '-' . $day;
        }
        return null;
    }
    ///////////////////////////////////////////  EXTERNAL USERS  //////////////////////////////////////////////////////////
    public function register()
    {
        $programs = inboundprogram::where('status', 1)->get();
        return view('auth.register', compact('programs'));
    }
    public function getFilteredPrograms(Request $request)
    {
        $query = inboundprogram::where('status', 1);
        if ($request->student_category == 2) {
            $query->whereNotIn('program_code', [98, 99]);
        }
        return response()->json($query->get(['id', 'name']));
    }
   
    public function StoreExternalUser(Request $request)
    {
        $user = Session::get('user'); 
        $request->validate([
            'student_category' => 'required',
            'FirstName' => 'required',
            'CGPA' => 'required|numeric|min:2.8',
            'LastName' => 'required',
            'program_id' => 'required_if:student_category,1,2',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', 'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/'],
        ],
        [
            'student_category.required' => 'Please select your student category',
            'FirstName.required' => 'Please Write student first name.',
            'LastName.required' => 'Please Write student last name.',
            'email.required' => 'Email is required. Please provide a valid email.',
            'email.unique' => 'This email is already registered. Please use a different email.',
            'program_id.required' => 'Please select your program',
            'CGPA.required' => 'Please write your current CGPA',
            'CGPA.min' => 'The student must have a CGPA of 2.8 or higher at the end of their 2nd semester.',
            'password.regex' => 'Password must be at least 8 characters long, include 1 uppercase letter, 1 number, and 1 special character.',
            'password.confirmed' => 'Passwords do not match.',

        ]);
        $studentNumber = ($request->student_category == 3) ? Null : 'STU'.mt_rand(1000, 9999);
        $satelliteStudentNumber = ($request->student_category == 3) ? 'SAT' . mt_rand(1000, 9999) : null;
        $program = inboundprogram::find($request->program_id);
        $programName = $program ? $program->program_name : null;

        $user_data=User::create([
            'student_category' => $request->student_category,
            'FirstName' => $request->FirstName,
            'LastName' => $request->LastName,
            'FullName' => $request->FirstName . ' ' . $request->LastName,
            'program_id' => $request->program_id ?? null,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'ExtStudentNo' => $studentNumber,
            'org_o' => $request->password,
            'CGPA' => $request->CGPA,
            'role_id' => '10',
            'ScStext' => $programName,
            'satellite_student' => $satelliteStudentNumber,
        ]);
        DB::table('model_has_roles')->insert([
            'model_type' => 'App\Models\User',
            'role_id'   => $user_data->role_id,
            'model_id'   => $user_data->id,
        ]);
        return redirect()->route('studentcreatelogin')->with('success', 'Registration successful. Please login.');
    }

    // public function ExternalUserLogin(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required'
    //     ], [
    //         'email.required' => 'Please enter your email address.',
    //         'email.email' => 'Invalid email format.',
    //         'password.required' => 'Please enter your password.'
    //     ]);
    //     $user = User::where('email', $request->email)->first();
    //     if (!$user) {
    //         return back()->with(['error' => 'No account found with this email.'])->withInput();
    //     }
    //     if (!$user->ExtStudentNo) {
    //         return back()->with(['error' => 'You are not an external student.'])->withInput();
    //     }
    //     if ($user->email !== $request->email) {
    //         return back()->with('error', 'The provided email does not match the registered student.');
    //     }
    //     if (!Auth::attempt($request->only('email', 'password'))) {
    //         return back()->with('error', 'The provided password is incorrect.');
    //     }
    //     if (Auth::check()) {
    //         Session::put('user', $user);
    //         return redirect()->route('home')->with('success', 'You have successfully logged in.');
    //     }
    // }
    public function ExternalUserLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Invalid email format.',
            'password.required' => 'Please enter your password.'
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with(['error' => 'No account found with this email.'])->withInput();
        }
        if (is_null($user->ExtStudentNo) && is_null($user->satellite_student)) {
            return back()->with(['error' => 'You are not an International or Satellite Campus student.'])->withInput();
        }
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->with('error', 'The provided password is incorrect.');
        }
        Session::put('user', $user);
        return redirect()->route('home')->with('success', 'You have successfully logged in.');
    }
    

    ///////////////////////////////////////////////  FOR RESET PASSWORD /////////////////////////////////////////////////////////////////
    public function forresetpassword()
    {
        return view('auth.forresetpassword');
    }

    public function generateUniqueID()
    {
        $prefix = 'ABC';
        $specialChars = '@$';
        $randomDigits = mt_rand(100000, 999999);
        $timestamp = now()->format('YmdHis');
        return $prefix . $specialChars . $randomDigits . $timestamp;
    }

    // public function forgetPassword(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //     ]);

    //     $user = User::where('email', $request->email)->first();

    //     if (!$user) {
    //         return back()->withErrors([
    //             'error' => 'Email Not Valid',
    //         ]);
    //     }
    //     if (!$user->unique_id) {
    //         $user->unique_id = $this->generateUniqueID();
    //     }
        
    //     $verification_code = rand(100000, 999999);
    //     $user->authenticated_id = $verification_code;
    //     $user->save();
        
    //     $verificationData = [
    //         'email' => $user->email,
    //         'name' => $user->name,
    //         'designation' => $user->designation,
    //         'verification_code' => $verification_code,
    //         'unique_id' => $user->unique_id,
    //     ];
    //     Mail::to($user->email)->send(new PasswordReset($verificationData));

    //     return redirect()->route('forresetpassword', ['unique_id' => $user->unique_id])
    //         ->with('success', 'Verification code has been sent to your email.');
    // }

    public function forgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
    
        $user = User::where('email', $request->email)->first();
    
        if (!$user) {
            return back()->withErrors([
                'error' => 'The provided email address does not exist in our records.',
            ]);
        }
    
        if (!$user->unique_id) {
            $user->unique_id = $this->generateUniqueID();
        }
    
        $verification_code = rand(100000, 999999);
        $user->authenticated_id = $verification_code;
        $user->save();
    
        $resetPasswordUrl = route('verification_code', ['unique_id' => $user->unique_id]);
    
        Mail::to($user->email)->send(new PasswordReset($verification_code, $resetPasswordUrl));
    
        return redirect()->route('forresetpassword', ['unique_id' => $user->unique_id])
            ->with('success', 'Verification code has been sent to your email.');
    }
    
    public function showVerificationPage($unique_id)
    {
        return view('auth.verification_code', compact('unique_id'));
    }

    public function resetPassword($unique_id)
    {
        $user = User::where('unique_id', $unique_id)->first();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid user');
        }
        
        return view('auth.resetpassword', compact('user'));
    }

    public function verifyCode(Request $request) 
    {
        $request->validate([
            'unique_id' => 'required',
            'authenticated_id' => 'required|numeric|digits:6',
        ]);
        $user = User::where('unique_id', $request->unique_id)->where('authenticated_id', $request->authenticated_id)->first();
       
        if (!$user) {
            return $this->handleVerificationFailure($request->unique_id);
        }
    
        $user->authenticated_id = null;
        $user->save();
    
        return $this->handleVerificationSuccess($request->unique_id);
    }

    protected function handleVerificationFailure($unique_id)
    {
        return redirect()->route('verification_code', ['unique_id' => $unique_id])
            ->with(['error' => 'Invalid verification code. Please try again.']);
    }
    
    protected function handleVerificationSuccess($unique_id)
    {
        return redirect()->route('resetpassword', ['unique_id' => $unique_id])
            ->with('success', 'Verification successful. You can now reset your password.');
    }
    
    ////////////////////////////////////////////// END FOR RESET PASSWORD ///////////////////////////////////////////////////////////////
    public function changePassword(Request $request)
    {
        $request->validate([
            'new_password' => [
                'required',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = User::where('unique_id', $request->id)->first();
        if ($user) {
            $user->password = Hash::make($request->new_password);
            $user->org_o = $request->new_password;
            $user->save();

            // Attempt login with new credentials
            $credentials = [
                'email' => $user->email,
                'password' => $request->new_password,
            ];

            if (Auth::attempt($credentials)) {
                return redirect()->route('login')->with('success', 'Password updated successfully');
            }
        }   
        return redirect()->back()->withErrors(['error' => 'Failed to update password.']);
    }

    public function logoutUser(Request $request) {

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    
}
