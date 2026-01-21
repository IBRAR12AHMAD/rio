<?php

namespace App\Http\Controllers;

use App\Models\VisaApplication;
use App\Models\country;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class VisaApplicationController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    /*================== without YAJRA code =====================*/
    // public function index()
    // {
    //     $role_data                  = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission       = $this->checkPermissions('manageapplication-all', $role_data);
    //     $check_read_permission      = $this->checkPermissions('manageapplication-read', $role_data);
    //     if($check_read_permission == true || $check_all_permission == true){
    //       $write_permission         = $this->checkPermissions('manageapplication-write', $role_data);
    //       $edit_permission          = $this->checkPermissions('manageapplication-edit', $role_data);
    //       $delete_permission        = $this->checkPermissions('manageapplication-delete', $role_data);
    //       if (in_array(Auth::user()->role_id, [1, 11])) {
    //         $fetchVisaApplication = VisaApplication::with('UserVisaName')->get();
    //       }else{
    //         $fetchVisaApplication = VisaApplication::where('created_by', Auth::user()->id)->with('UserVisaName')->get();
    //       }
            
    //         $userHasRecord = VisaApplication::where('created_by', Auth::user()->id)->exists();
    //         return view('visaApplication.manage', compact('fetchVisaApplication','userHasRecord','write_permission','edit_permission','delete_permission','check_all_permission'));
    //     }else{
    //         $error = "403";
    //         $heading = "Oops! Forbidden";
    //         $message = "You don't have permission to access this module";
    //         return view('errors.error',compact('message','error','heading'));
    //     }
    // }
    /*=================== Apply yajra on this code ================*/
    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageapplication-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageapplication-read', $role_data);

        if ($check_read_permission || $check_all_permission) {
            $write_permission = $this->checkPermissions('manageapplication-write', $role_data);
            $edit_permission = $this->checkPermissions('manageapplication-edit', $role_data);
            $delete_permission = $this->checkPermissions('manageapplication-delete', $role_data);
            $userHasRecord = VisaApplication::where('created_by', Auth::user()->id)->exists();

            if ($request->ajax()) {
                $query = VisaApplication::with('UserVisaName')
                    ->select('id', 'application_id', 'visa_file', 'visa_interview_file', 'visa_interview', 'created_by');

                if (!in_array(Auth::user()->role_id, [1, 11])) {
                    $query->where('created_by', Auth::user()->id);
                }

                return DataTables::of($query)
                    ->addColumn('student_name', fn($row) => $row->UserVisaName->FullName ?? $row->UserVisaName->name ?? 'N/A')
                    ->addColumn('visa_file', function ($row) {
                        $ext = pathinfo($row->visa_file, PATHINFO_EXTENSION);
                        if (!$row->visa_file) return '<span class="text-muted">N/A</span>';
                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                            return '<a href="' . asset('public/uploads/Visa Application Document/' . $row->visa_file) . '" target="_blank"><img src="' . asset('public/uploads/Visa Application Document/' . $row->visa_file) . '" width="60" height="60" style="object-fit: cover; border-radius: 4px;" /></a>';
                        } elseif (strtolower($ext) === 'pdf') {
                            return '<a href="' . asset('public/uploads/Visa Application Document/' . $row->visa_file) . '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-file"></i> View</a>';
                        }
                        return 'N/A';
                    })
                    ->addColumn('visa_interview_file', function ($row) {
                        $ext = pathinfo($row->visa_interview_file, PATHINFO_EXTENSION);
                        if (!$row->visa_interview_file) return '<span class="text-muted">N/A</span>';
                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                            return '<a href="' . asset('public/uploads/Visa Interview Document/' . $row->visa_interview_file) . '" target="_blank"><img src="' . asset('public/uploads/Visa Interview Document/' . $row->visa_interview_file) . '" width="60" height="60" style="object-fit: cover; border-radius: 4px;" /></a>';
                        } elseif (strtolower($ext) === 'pdf') {
                            return '<a href="' . asset('public/uploads/Visa Interview Document/' . $row->visa_interview_file) . '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-file"></i> View</a>';
                        }
                        return 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return $row->visa_interview == 1 
                            ? '<div class="badge bg-success">Online Visa</div>' 
                            : '<div class="badge bg-info">Via embassy/consulate</div>';
                    })
                    ->addColumn('action', function ($row) use ($edit_permission, $check_all_permission) {
                        $btns = '';
                        if ($edit_permission || $check_all_permission) {
                            $btns .= '<a href="' . route('viewapplication', $row->id) . '" class="btn btn-info mx-1" style="color: #fff;"><i class="bx bx-show"></i></a>';
                            if (in_array(Auth::user()->role_id, [1, 11])) {
                                $btns .= '<a href="' . route('editapplication', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;"><i class="bx bx-edit"></i></a>';
                            }
                        }
                        return $btns;
                    })
                    ->rawColumns(['visa_file', 'visa_interview_file', 'status', 'action'])
                    ->make(true);
            }

            return view('visaApplication.manage', compact(
                'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission', 'userHasRecord'
            ));
        }

        return view('errors.error', [
            'error' => '403',
            'heading' => 'Oops! Forbidden',
            'message' => "You don't have permission to access this module"
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fetchCountries = country::where('status', 1)->get();
        return view('visaApplication.add', compact('fetchCountries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'country' => 'required|exists:countries,id',
            'method_of_application' => 'required|in:0,1',
            'visa_interview' => 'required|in:0,1',
            'visa_file' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'visa_interview_file' => 'required_if:visa_interview,1|file|mimes:jpg,jpeg,png,pdf',
        ], [
            'country.required' => 'Please select a destination country.',
            'method_of_application.required' => 'Please select the method of application.',
            'visa_interview.required' => 'Please specify whether you have scheduled a visa interview.',
            'visa_file.required' => 'Please upload the visa application confirmation document.',
            'visa_file.mimes' => 'Visa file must be a JPG, JPEG, PNG, or PDF.',
            'visa_interview_file.required_if' => 'Please upload the visa interview document if interview is scheduled.',
            'visa_interview_file.mimes' => 'Visa interview file must be a JPG, JPEG, PNG, or PDF.',
        ]);
        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $visaFileName = $request->file('visa_file')->getClientOriginalName();
        $request->file('visa_file')->move(public_path('uploads/Visa Application Document'), $visaFileName);
       
        $visaInterviewFileName = null;
        if ($request->visa_interview == 1 && $request->hasFile('visa_interview_file')) {
            $visaInterviewFileName = $request->file('visa_interview_file')->getClientOriginalName();
            $request->file('visa_interview_file')->move(public_path('uploads/Visa Interview Document'), $visaInterviewFileName);
        }

        $user = Auth::user();
        VisaApplication::create([
            'created_by' => $user->id,
            'application_id' => $application->id,
            'update_by_admin' => null,
            'country' => $request->country,
            'method_of_application' => $request->method_of_application,
            'visa_file' => $visaFileName,
            'visa_interview' => $request->visa_interview,
            'visa_interview_file' => $visaInterviewFileName,
        ]);
        return redirect()->route('manageapplication')->with('success', 'Visa application submitted successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(VisaApplication $visaApplication, $id)
    {
        $visaApplication = VisaApplication::findOrFail($id);
        $countries = Country::pluck('name', 'id');

        return view('visaApplication.view', compact('visaApplication', 'countries'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VisaApplication $visaApplication, $id)
    {
        $visaApplication = VisaApplication::findorFail($id);
        $fetchCountries = Country::where('status', 1)->get();
        return view('visaApplication.edit', compact('visaApplication', 'fetchCountries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $record = VisaApplication::findOrFail($request->id);

        $rules = [
            'country' => 'required|integer|exists:countries,id',
            'method_of_application' => 'required|in:1,2',
            'visa_interview' => 'required|in:0,1',
        ];

        if (!$request->hasFile('visa_file') && !$record->visa_file) {
            $rules['visa_file'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:2048';
        } elseif ($request->hasFile('visa_file')) {
            $rules['visa_file'] = 'file|mimes:pdf,jpg,jpeg,png|max:2048';
        }

        if ($request->visa_interview == 1 && !$request->hasFile('visa_interview_file') && !$record->visa_interview_file) {
            $rules['visa_interview_file'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:2048';
        } elseif ($request->hasFile('visa_interview_file')) {
            $rules['visa_interview_file'] = 'file|mimes:pdf,jpg,jpeg,png|max:2048';
        }

        $request->validate($rules, [
            'country.required' => 'Please select a destination country.',
            'method_of_application.required' => 'Please choose how you will apply.',
            'visa_interview.required' => 'Please indicate if you have scheduled an interview.',
            'visa_file.required' => 'Please upload the visa application document.',
            'visa_file.mimes' => 'Visa file must be a PDF, JPG, JPEG, or PNG.',
            'visa_interview_file.required' => 'Please upload the visa interview document.',
            'visa_interview_file.mimes' => 'Interview file must be a PDF, JPG, JPEG, or PNG.',
        ]);

        $update_data = [
            'country' => $request->country,
            'method_of_application' => $request->method_of_application,
            'visa_interview' => $request->visa_interview,
        ];

        if ($request->hasFile('visa_file')) {
            $path = public_path('uploads/Visa Application Document/');
            if ($record->visa_file && File::exists($path . $record->visa_file)) {
                File::delete($path . $record->visa_file);
            }

            $file = $request->file('visa_file');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['visa_file'] = $fileName;
        }

        if ($request->hasFile('visa_interview_file')) {
            $path = public_path('uploads/Visa Interview Document/');
            if ($record->visa_interview_file && File::exists($path . $record->visa_interview_file)) {
                File::delete($path . $record->visa_interview_file);
            }

            $file = $request->file('visa_interview_file');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['visa_interview_file'] = $fileName;
        }

        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;

        $record->update($update_data);

        return redirect()->route('manageapplication')->with('success', 'Visa Application updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VisaApplication $visaApplication)
    {
        //
    }
}
