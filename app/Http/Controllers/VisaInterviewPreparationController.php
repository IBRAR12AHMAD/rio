<?php

namespace App\Http\Controllers;

use App\Models\VisaInterviewPreparation;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class VisaInterviewPreparationController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data                  = $this->checkRole(Auth::user()->role_id);
        $check_all_permission       = $this->checkPermissions('manageapplication-all', $role_data);
        $check_read_permission      = $this->checkPermissions('manageapplication-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission         = $this->checkPermissions('manageapplication-write', $role_data);
          $edit_permission          = $this->checkPermissions('manageapplication-edit', $role_data);
          $delete_permission        = $this->checkPermissions('manageapplication-delete', $role_data);
        $userHasRecord = VisaInterviewPreparation::where('created_by', Auth::user()->id)->exists();
        if (in_array(Auth::user()->role_id, [1, 11])) {
            $fetchDataForInterview = VisaInterviewPreparation::with('UserNameShow')->get();
        }else{
            $fetchDataForInterview = VisaInterviewPreparation::with('UserNameShow')->where('created_by', Auth::user()->id)->get();
        }
        $requiredChecklist = ['prepared_explanation', 'financial_proof', 'return_confirm', 'reviewed_tips'];
        foreach ($fetchDataForInterview as $item) {
            $userChecklist = is_array($item->checklist) ? $item->checklist : json_decode($item->checklist, true);
            $item->allChecklistMet = !array_diff($requiredChecklist, $userChecklist ?? []);
        }
        return view('visaInterview.manage', compact('userHasRecord','fetchDataForInterview','write_permission','edit_permission','delete_permission','check_all_permission'));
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
        return view('visaInterview.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'checklist' => 'required|array|min:4',
            'checklist.*' => 'required|string|in:prepared_explanation,financial_proof,return_confirm,reviewed_tips',
            'interview_optional_upload' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'checklist.required' => 'Please confirm all checklist items.',
            'checklist.min' => 'You must confirm all four checklist items.',
            'interview_optional_upload.mimes' => 'Interview file must be a JPG, JPEG, PNG, or PDF.',
            'interview_optional_upload.max' => 'File size must not exceed 2MB.',
        ]);

        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }

        $interviewFileName = null;
        if ($request->hasFile('interview_optional_upload')) {
            $interviewFileName = $request->file('interview_optional_upload')->getClientOriginalName();
            $request->file('interview_optional_upload')->move(public_path('uploads/Visa Interview Optional'), $interviewFileName);
        }
        VisaInterviewPreparation::create([
            'created_by' => Auth::id(),
            'application_id' => $application->id,
            'checklist' => json_encode($request->checklist),
            'interview_optional_upload' => $interviewFileName,
        ]);

        return redirect()->route('manageinterview')->with('success', 'Visa interview form submitted successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(VisaInterviewPreparation $visaInterviewPreparation, $id)
    {
        $visaInterviewPreparation = visaInterviewPreparation::findorFail($id);
        return view('visaInterview.view', compact('visaInterviewPreparation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VisaInterviewPreparation $visaInterviewPreparation,$id)
    {
        $EditvisaInterviewPreparation = VisaInterviewPreparation::findOrFail($id);
        $userChecklist = is_array($EditvisaInterviewPreparation->checklist)
            ? $EditvisaInterviewPreparation->checklist
            : json_decode($EditvisaInterviewPreparation->checklist, true);
        $checklistItems = [
            'prepared_explanation' => 'I am prepared to explain my exchange program.',
            'financial_proof' => 'I can show proof of financial support.',
            'return_confirm' => 'I can confirm I’ll return after the program ends.',
            'reviewed_tips' => 'I have reviewed interview tips.',
        ];
        $uploadFile = null;
        if ($EditvisaInterviewPreparation->interview_optional_upload) {
            $ext = pathinfo($EditvisaInterviewPreparation->interview_optional_upload, PATHINFO_EXTENSION);
            $filePath = asset('public/uploads/Visa Interview Optional/' . $EditvisaInterviewPreparation->interview_optional_upload);
            $uploadFile = [
                'ext' => strtolower($ext),
                'path' => $filePath,
            ];
        }

        return view('visaInterview.edit', compact('EditvisaInterviewPreparation','userChecklist','checklistItems','uploadFile'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VisaInterviewPreparation $visaInterviewPreparation)
    {
        $request->validate([
            'id' => 'required|exists:visa_interview_preparations,id',
            'checklist' => 'required|array|min:1',
            'checklist.*' => 'in:prepared_explanation,financial_proof,return_confirm,reviewed_tips',
            'interview_optional_upload' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'checklist.required' => 'Please confirm all checklist items.',
        ]);

        $record = VisaInterviewPreparation::findOrFail($request->id);

        $update_data = [
            'checklist' => json_encode($request->checklist),
        ];

        if ($request->hasFile('interview_optional_upload')) {
            $path = public_path('uploads/Visa Interview Optional/');
            if ($record->interview_optional_upload && File::exists($path . $record->interview_optional_upload)) {
                File::delete($path . $record->interview_optional_upload);
            }
            $file = $request->file('interview_optional_upload');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['interview_optional_upload'] = $fileName;
        }
        
        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;

        $record->update($update_data);

        return redirect()->route('manageinterview')->with('success', 'Visa Interview Preparation updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VisaInterviewPreparation $visaInterviewPreparation)
    {
        //
    }
}
