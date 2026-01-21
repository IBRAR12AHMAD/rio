<?php

namespace App\Http\Controllers;

use App\Models\HecNocConfirmation;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HecNocConfirmationController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data                  = $this->checkRole(Auth::user()->role_id);
        $check_all_permission       = $this->checkPermissions('manageconfirmation-all', $role_data);
        $check_read_permission      = $this->checkPermissions('manageconfirmation-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission         = $this->checkPermissions('manageconfirmation-write', $role_data);
          $edit_permission          = $this->checkPermissions('manageconfirmation-edit', $role_data);
          $delete_permission        = $this->checkPermissions('manageconfirmation-delete', $role_data);
        $userHasRecord = HecNocConfirmation::where('created_by', Auth::user()->id)->exists();
        $fetchDataOfHocConfirrmation = HecNocConfirmation::with('StudentName')->get();
        return view('hecConfirmation.manage', compact('userHasRecord','fetchDataOfHocConfirrmation','write_permission','edit_permission','delete_permission','check_all_permission'));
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
        return view('hecConfirmation.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'hec_noc_received' => 'required|in:0,1',
            'hec_noc_file' => 'required_if:hec_noc_received,1|file|mimes:jpg,jpeg,png,pdf',
            'conditional_offer_riphah' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        ], [
            'hec_noc_received.required' => 'Please indicate whether you have received your HEC NOC.',
            'hec_noc_file.required_if' => 'Please upload your HEC NOC if you have received it.',
            'hec_noc_file.mimes' => 'HEC NOC must be a file of type: JPG, JPEG, PNG, or PDF.',
            'conditional_offer_riphah.mimes' => 'Offer Letter must be a file of type: JPG, JPEG, PNG, or PDF.',
        ]);

        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }

        $hecNocFileName = null;
        if ($request->hec_noc_received == 1 && $request->hasFile('hec_noc_file')) {
            $hecNocFileName = $request->file('hec_noc_file')->getClientOriginalName();
            $request->file('hec_noc_file')->move(public_path('uploads/HEC NOC Documents'), $hecNocFileName);
        }

        $offerLetterFileName = null;
        if ($request->hasFile('conditional_offer_riphah')) {
            $offerLetterFileName = $request->file('conditional_offer_riphah')->getClientOriginalName();
            $request->file('conditional_offer_riphah')->move(public_path('uploads/Conditional Offer Letters'), $offerLetterFileName);
        }

        $user = Auth::user();
        HecNocConfirmation::create([
            'created_by' => $user->id,
            'application_id' => $application->id,
            'hec_noc_received' => $request->hec_noc_received,
            'hec_noc_file' => $hecNocFileName,
            'conditional_offer_riphah' => $offerLetterFileName,
            'update_by_admin' => null,
        ]);

        return redirect()->route('manageconfirmation')->with('success', 'HEC NOC confirmation submitted successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, HecNocConfirmation $hecNocConfirmation)
    {
        $confirmation = HecNocConfirmation::findorFail($request->id);
        return view('hecConfirmation.view', compact('confirmation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, HecNocConfirmation $hecNocConfirmation)
    {
        $confirmation = HecNocConfirmation::findorFail($request->id);
        return view('hecConfirmation.edit', compact('confirmation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HecNocConfirmation $hecNocConfirmation)
    {
        $request->validate([
            'hec_noc_received' => 'required|in:1,0',
            'hec_noc_file' => 'nullable|mimes:pdf,jpg,jpeg,png',
            'conditional_offer_riphah' => 'nullable|mimes:pdf,jpg,jpeg,png',
        ]);

        $data = HecNocConfirmation::findOrFail($request->id);

        $update_data = [
            'hec_noc_received' => $request->hec_noc_received,
        ];
        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;
        $hecNocPath = public_path('uploads/HEC NOC Documents/');
        $offerLetterPath = public_path('uploads/Conditional Offer Letters/');

        // === HEC NOC File Upload ===
        if ($request->hasFile('hec_noc_file')) {
            if ($data->hec_noc_file && file_exists($hecNocPath . $data->hec_noc_file)) {
                unlink($hecNocPath . $data->hec_noc_file);
            }

            $hecNocFile = $request->file('hec_noc_file');
            $hecNocName = $hecNocFile->getClientOriginalName();
            $hecNocFile->move($hecNocPath, $hecNocName);

            $update_data['hec_noc_file'] = $hecNocName;
        }

        // === Conditional Offer File Upload ===
        if ($request->hasFile('conditional_offer_riphah')) {
            if ($data->conditional_offer_riphah && file_exists($offerLetterPath . $data->conditional_offer_riphah)) {
                unlink($offerLetterPath . $data->conditional_offer_riphah);
            }

            $offerFile = $request->file('conditional_offer_riphah');
            $offerName = $offerFile->getClientOriginalName();
            $offerFile->move($offerLetterPath, $offerName);

            $update_data['conditional_offer_riphah'] = $offerName;
        }
        $data->update($update_data);

        return redirect()->route('manageconfirmation')->with('success', 'Record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HecNocConfirmation $hecNocConfirmation)
    {
        //
    }
}
