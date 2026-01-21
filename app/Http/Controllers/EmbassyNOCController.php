<?php

namespace App\Http\Controllers;

use App\Models\EmbassyNOC;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EmbassyNOCController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data                  = $this->checkRole(Auth::user()->role_id);
        $check_all_permission       = $this->checkPermissions('managenoc-all', $role_data);
        $check_read_permission      = $this->checkPermissions('managenoc-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission         = $this->checkPermissions('managenoc-write', $role_data);
          $edit_permission          = $this->checkPermissions('managenoc-edit', $role_data);
          $delete_permission        = $this->checkPermissions('managenoc-delete', $role_data);
        $userHasRecord = EmbassyNOC::where('created_by', Auth::user()->id)->exists();
        if (in_array(Auth::user()->role_id, [1, 11])) {
            $fetchDataOfEmbacyNOC = EmbassyNOC::with('StudentName')->get();
        }else{
            $fetchDataOfEmbacyNOC = EmbassyNOC::where('created_by', Auth::user()->id)->with('StudentName')->get();
        }
        return view('embassynoc.manage',compact('userHasRecord','fetchDataOfEmbacyNOC','write_permission','edit_permission','delete_permission','check_all_permission'));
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
        return view('embassynoc.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'embassy_noc' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'embassy_visa_applied' => 'required|in:0,1',
            'embassy_visa_document_required' => 'required_if:embassy_visa_applied,1|file|mimes:jpg,jpeg,png,pdf',
            'embassy_visa_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        ], [
            'embassy_noc.required' => 'Please upload your Embassy NOC.',
            'embassy_noc.mimes' => 'Embassy NOC must be a file of type: JPG, JPEG, PNG, or PDF.',
            'embassy_visa_applied.required' => 'Please indicate whether you have applied for your Pakistan Student Visa.',
            'embassy_visa_document_required.required_if' => 'Please upload your Visa Document if you have applied.',
            'embassy_visa_document_required.mimes' => 'Visa Document must be a file of type: JPG, JPEG, PNG, or PDF.',
            'embassy_visa_document.mimes' => 'Visa Document must be a file of type: JPG, JPEG, PNG, or PDF.',
        ]);

        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $embassyNocFileName = null;
        if ($request->hasFile('embassy_noc')) {
            $embassyNocFileName = $request->file('embassy_noc')->getClientOriginalName();
            $request->file('embassy_noc')->move(public_path('uploads/Embassy NOC Documents'), $embassyNocFileName);
        }

        $visaDocumentRequiredFileName = null;
        if ($request->embassy_visa_applied == 1 && $request->hasFile('embassy_visa_document_required')) {
            $visaDocumentRequiredFileName = $request->file('embassy_visa_document_required')->getClientOriginalName();
            $request->file('embassy_visa_document_required')->move(public_path('uploads/Embassy Visa Documents Required'), $visaDocumentRequiredFileName);
        }

        $visaDocumentOptionalFileName = null;
        if ($request->hasFile('embassy_visa_document')) {
            $visaDocumentOptionalFileName = $request->file('embassy_visa_document')->getClientOriginalName();
            $request->file('embassy_visa_document')->move(public_path('uploads/Visa Application Confirmation or actual Visa document'), $visaDocumentOptionalFileName);
        }
        EmbassyNOC::create([
            'created_by' => Auth::id(),
            'application_id' => $application->id,
            'embassy_noc' => $embassyNocFileName,
            'embassy_visa_applied' => $request->embassy_visa_applied,
            'embassy_visa_document_required' => $visaDocumentRequiredFileName,
            'embassy_visa_document' => $visaDocumentOptionalFileName,
            'update_by_admin' => null,
        ]);

        return redirect()->route('managenoc')->with('success', 'Embassy NOC and Visa information submitted successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show(EmbassyNOC $embassyNOC, $id)
    {
        $records = EmbassyNOC::findorFail($id);
        return view('embassynoc.view', compact('records'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmbassyNOC $embassyNOC, $id)
    {
        $noc = EmbassyNOC::findorFail($id);
        return view('embassynoc.edit', compact('noc'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmbassyNOC $embassyNOC)
    {

        $noc = EmbassyNOC::findOrFail($request->id);
        $update_data = [];
        if ($request->hasFile('embassy_noc')) {
            if ($noc->embassy_noc && file_exists(public_path('uploads/Embassy NOC Documents/' . $noc->embassy_noc))) {
                unlink(public_path('uploads/Embassy NOC Documents/' . $noc->embassy_noc));
            }
            $file = $request->file('embassy_noc');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('uploads/Embassy NOC Documents'), $filename);
            $update_data['embassy_noc'] = $filename;
        }

        // Optional Visa Document
        if ($request->hasFile('embassy_visa_document')) {
            if ($noc->embassy_visa_document && file_exists(public_path('uploads/Visa Application Confirmation or actual Visa document/' . $noc->embassy_visa_document))) {
                unlink(public_path('uploads/Visa Application Confirmation or actual Visa document/' . $noc->embassy_visa_document));
            }
            $file = $request->file('embassy_visa_document');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('uploads/Visa Application Confirmation or actual Visa document'), $filename);
            $update_data['embassy_visa_document'] = $filename;
        }

        // Required Visa Document
        if ($request->embassy_visa_applied == 1 && $request->hasFile('embassy_visa_document_required')) {
            if ($noc->embassy_visa_document_required && file_exists(public_path('uploads/Embassy Visa Documents Required/' . $noc->embassy_visa_document_required))) {
                unlink(public_path('uploads/Embassy Visa Documents Required/' . $noc->embassy_visa_document_required));
            }
            $file = $request->file('embassy_visa_document_required');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('uploads/Embassy Visa Documents Required'), $filename);
            $update_data['embassy_visa_document_required'] = $filename;
        }
        $update_data['embassy_visa_applied'] = $request->embassy_visa_applied;
        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;

        $noc->update($update_data);

        return redirect()->route('managenoc')->with('success', 'Embassy NOC and Visa information updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmbassyNOC $embassyNOC)
    {
        //
    }
}
