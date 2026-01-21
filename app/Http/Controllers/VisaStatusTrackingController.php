<?php

namespace App\Http\Controllers;

use App\Models\ApplicationForm;
use App\Models\VisaStatusTracking;
use App\Models\VisaApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class VisaStatusTrackingController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data                  = $this->checkRole(Auth::user()->role_id);
        $check_all_permission       = $this->checkPermissions('managevisastatus-all', $role_data);
        $check_read_permission      = $this->checkPermissions('managevisastatus-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission         = $this->checkPermissions('managevisastatus-write', $role_data);
          $edit_permission          = $this->checkPermissions('managevisastatus-edit', $role_data);
          $delete_permission        = $this->checkPermissions('managevisastatus-delete', $role_data);
          if (in_array(Auth::user()->role_id, [1, 11])) {
            $fetchDataOfVisaStatus = VisaStatusTracking::with('StudentName')->get();
          }else{
            $fetchDataOfVisaStatus = VisaStatusTracking::with('StudentName')->where('created_by', Auth::user()->id)->get();
          }
          $userHasRecord = VisaStatusTracking::where('created_by', Auth::user()->id)->exists();
        return view('visaStatusTracking.manage', compact('fetchDataOfVisaStatus','userHasRecord','write_permission','edit_permission','delete_permission','check_all_permission'));
        }else{
            $error = "403";
            $heading = "Oops! Forbidden";
            $message = "You don't have permission to access this module";
            return view('errors.error',compact('message','error','heading'));
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $application = ApplicationForm::where('created_by', Auth::user()->id)->pluck('id');
        $selectedCountry = VisaApplication::with('countryRelation')->where('created_by', Auth::user()->id)->whereIn('application_id', $application)->first();
        $link = $visaPortalLink ?? 'https://www.vfsglobal.com/';
        return view('visaStatusTracking.add', compact('selectedCountry','link'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'visa_submission_date' => 'required|date',
            'visa_tracking_number' => 'nullable|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'expected_travel_date' => 'required|date',
            'visa_received' => 'required|in:0,1',
            'visa_received_file' => 'required_if:visa_received,1|file|mimes:jpg,jpeg,png,pdf',
        ], [
            'visa_submission_date.required' => 'Please select the date of visa submission.',
            'expected_travel_date.required' => 'Please enter the expected travel date.',
            'visa_received.required' => 'Please indicate whether you have received your visa.',
            'visa_received_file.required_if' => 'Please upload your visa document if you have received it.',
            'visa_received_file.mimes' => 'Visa document must be a JPG, JPEG, PNG, or PDF file.',
        ]);

        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }

        $visaReceivedFileName = null;
        if ($request->visa_received == 1 && $request->hasFile('visa_received_file')) {
            $visaReceivedFileName = $request->file('visa_received_file')->getClientOriginalName();
            $request->file('visa_received_file')->move(public_path('uploads/Visa Received Document'), $visaReceivedFileName);
        }

        VisaStatusTracking::create([
            'created_by' => Auth::id(),
            'application_id' => $application->id,
            'country_id' => $request->country_id,
            'update_by_admin' => null,
            'visa_submission_date' => $request->visa_submission_date,
            'visa_tracking_number' => $request->visa_tracking_number,
            'expected_travel_date' => $request->expected_travel_date,
            'visa_received' => $request->visa_received,
            'visa_received_file' => $visaReceivedFileName,
        ]);

        return redirect()->route('managevisastatus')->with('success', 'Visa status submitted successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(VisaStatusTracking $visaStatusTracking, $id)
    {
        $visaStatus = VisaStatusTracking::with('CountryName')->findorFail($id);
        return view('visaStatusTracking.view', compact('visaStatus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VisaStatusTracking $visaStatusTracking, $id)
    {
        $application = ApplicationForm::where('created_by', Auth::user()->id)->pluck('id');
        $selectedCountry = VisaApplication::with('countryRelation')->where('created_by', Auth::user()->id)->whereIn('application_id', $application)->first();
        $link = $visaPortalLink ?? 'https://www.vfsglobal.com/';
        $visaStatusTracking = VisaStatusTracking::FindOrFail($id);
        return view('visaStatusTracking.edit', compact('visaStatusTracking','selectedCountry','link'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $visaStatusTracking = VisaStatusTracking::findOrFail($request->id);
        $rules = [
            'visa_submission_date' => 'required|date',
            'visa_tracking_number' => 'nullable|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'expected_travel_date' => 'required|date',
            'visa_received' => 'required|in:0,1',
        ];
        if (
            $request->visa_received == 1 &&
            !$request->hasFile('visa_received_file') &&
            !$visaStatusTracking->visa_received_file
        ) {
            $rules['visa_received_file'] = 'required|file|mimes:jpg,jpeg,png,pdf';
        } elseif ($request->hasFile('visa_received_file')) {
            $rules['visa_received_file'] = 'file|mimes:jpg,jpeg,png,pdf';
        }

        $request->validate($rules, [
            'visa_submission_date.required' => 'Please select the date of visa submission.',
            'expected_travel_date.required' => 'Please enter the expected travel date.',
            'visa_received.required' => 'Please indicate whether you have received your visa.',
            'visa_received_file.required' => 'Please upload your visa document if you have received it.',
            'visa_received_file.mimes' => 'Visa document must be a JPG, JPEG, PNG, or PDF file.',
        ]);
        $update_data = [
            'country_id' => $request->country_id,
            'visa_submission_date' => $request->visa_submission_date,
            'visa_tracking_number' => $request->visa_tracking_number,
            'expected_travel_date' => $request->expected_travel_date,
            'visa_received' => $request->visa_received,
        ];
        if ($request->hasFile('visa_received_file')) {
            $path = public_path('uploads/Visa Received Document/');
            if (
                $visaStatusTracking->visa_received_file &&
                File::exists($path . $visaStatusTracking->visa_received_file)
            ) {
                File::delete($path . $visaStatusTracking->visa_received_file);
            }

            $file = $request->file('visa_received_file');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['visa_received_file'] = $fileName;
        }

        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;

        $visaStatusTracking->update($update_data);

        return redirect()->route('managevisastatus')->with('success', 'Visa Status updated successfully!');
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VisaStatusTracking $visaStatusTracking)
    {
        //
    }
}
