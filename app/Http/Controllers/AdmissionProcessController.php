<?php

namespace App\Http\Controllers;

use App\Models\AdmissionProcess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use App\Models\ApplicationForm;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class AdmissionProcessController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageadmission-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageadmission-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission = $this->checkPermissions('manageadmission-write', $role_data);
          $edit_permission = $this->checkPermissions('manageadmission-edit', $role_data);
          $delete_permission = $this->checkPermissions('manageadmission-delete', $role_data);
        $userHasRecord = AdmissionProcess::where('created_by', Auth::user()->id)->exists();
        if (in_array(Auth::user()->role_id, [1,11])) {
            $fetchDataOfAdmissionProcess = AdmissionProcess::with('StudentName')->get();
        }else{
            $fetchDataOfAdmissionProcess = AdmissionProcess::where('created_by', Auth::user()->id)->with('StudentName')->get();
        }
        return view('EligibilityAndAdmission.manage', compact('userHasRecord','fetchDataOfAdmissionProcess', 'write_permission','edit_permission','delete_permission','check_all_permission'));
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
        return view('EligibilityAndAdmission.add');
    }

    /**
     * Store a newly created resource in storage.
     */

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'fee_payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
    //         'academic_document_names' => 'required|array',
    //         'academic_document_names.*' => 'required|string|max:255',
    //         'academic_documents' => 'required|array',
    //         'academic_documents.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
    //         'hod_approved' => 'required|in:0,1',
    //         'approval_letter' => 'required_if:hod_approved,1|file|mimes:jpg,jpeg,png,pdf|max:5120',
    //     ], [
    //         'fee_payment_proof.required' => 'Please upload the proof of fee payment.',
    //         'academic_document_names.*.required' => 'Please enter the name of each academic document.',
    //         'academic_documents.required' => 'Please upload your academic documents.',
    //         'academic_documents.*.mimes' => 'Each academic document must be JPG, JPEG, PNG, or PDF.',
    //         'hod_approved.required' => 'Please select if your HOD/Dean has approved your documents.',
    //         'approval_letter.required_if' => 'Approval letter is required if your HOD/Dean has approved.',
    //         'approval_letter.mimes' => 'Approval letter must be a JPG, JPEG, PNG, or PDF.',
    //     ]);

    //     $application = ApplicationForm::where('created_by', Auth::id())->first();
    //     if (!$application) {
    //         return back()->withErrors(['error' => 'No application form found for the current user.']);
    //     }
    //     // Save fee proof
    //     $feePaymentFileName = null;
    //     if ($request->hasFile('fee_payment_proof')) {
    //         $feePaymentFile = $request->file('fee_payment_proof');
    //         $feePaymentFileName = $feePaymentFile->getClientOriginalName();
    //         $feePaymentFile->move(public_path('uploads/Fee payment proof'), $feePaymentFileName);
    //     }

    //     // Save academic documents
    //     $academicFiles = [];
    //     if ($request->hasFile('academic_documents')) {
    //         foreach ($request->file('academic_documents') as $file) {
    //             $name = $file->getClientOriginalName();
    //             $file->move(public_path('uploads/Eligibility & Admission(ademic_documents)'), $name);
    //             $academicFiles[] = $name;
    //         }
    //     }

    //     // Save approval letter (if HOD approved)
    //     $approvalLetterFileName = null;
    //     if ($request->hod_approved == 1 && $request->hasFile('approval_letter')) {
    //         $approvalFile = $request->file('approval_letter');
    //         $approvalLetterFileName = $approvalFile->getClientOriginalName();
    //         $approvalFile->move(public_path('uploads/HOD-Dean approval letters'), $approvalLetterFileName);
    //     }
    //     AdmissionProcess::create([
    //         'created_by' => Auth::id(),
    //         'application_id' => $application->id,
    //         'update_by_admin' => null,
    //         'fee_payment_proof' => $feePaymentFileName,
    //         'academic_documents' => json_encode($academicFiles),
    //         'hod_approved' => $request->hod_approved,
    //         'approval_letter' => $approvalLetterFileName,
    //     ]);

    //     return redirect()->route('manageadmission')->with('success', 'Eligibility & Admission Process submitted successfully.');
    // }
    public function store(Request $request)
    {
        $request->validate([
            'fee_payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            // 'academic_document_names' => 'required|array',
            // 'academic_document_names.*' => 'required|string|max:255',
            // 'academic_documents' => 'required|array',
            // 'academic_documents.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'hod_approved' => 'required|in:0,1',
            'approval_letter' => 'required_if:hod_approved,1|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'fee_payment_proof.required' => 'Please upload the proof of fee payment.',
            // 'academic_document_names.*.required' => 'Please enter the name of each academic document.',
            // 'academic_documents.required' => 'Please upload your academic documents.',
            // 'academic_documents.*.mimes' => 'Each academic document must be JPG, JPEG, PNG, or PDF.',
            'hod_approved.required' => 'Please select if your HOD/Dean has approved your documents.',
            'approval_letter.required_if' => 'Approval letter is required if your HOD/Dean has approved.',
            'approval_letter.mimes' => 'Approval letter must be a JPG, JPEG, PNG, or PDF.',
        ]);

        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $feePaymentFileName = null;
        if ($request->hasFile('fee_payment_proof')) {
            $feePaymentFile = $request->file('fee_payment_proof');
            $feePaymentFileName = $feePaymentFile->getClientOriginalName();
            $feePaymentFile->move(public_path('uploads/Fee payment proof'), $feePaymentFileName);
        }
     
        // $academicDocumentNames = [];
        // $academicDocumentFiles = [];

        // $names = $request->academic_document_names;
        // $files = $request->file('academic_documents');

        // if (count($names) !== count($files)) {
        //     return back()->withErrors(['academic_documents' => 'Mismatch between document names and uploaded files.']);
        // }

        // foreach ($files as $index => $file) {
        //     $originalName = $file->getClientOriginalName();
        //     $file->move(public_path('uploads/Eligibility & Admission(ademic_documents)'), $originalName);

        //     $academicDocumentNames[] = $names[$index] ?? 'Untitled Document';
        //     $academicDocumentFiles[] = $originalName;
        // }

        $approvalLetterFileName = null;
        if ($request->hod_approved == 1 && $request->hasFile('approval_letter')) {
            $approvalFile = $request->file('approval_letter');
            $approvalLetterFileName = $approvalFile->getClientOriginalName();
            $approvalFile->move(public_path('uploads/HOD-Dean approval letters'), $approvalLetterFileName);
        }
        AdmissionProcess::create([
            'created_by' => Auth::user()->id,
            'application_id' => $application->id,
            'update_by_admin' => null,
            'fee_payment_proof' => $feePaymentFileName,
            // 'academic_document_names' => json_encode($academicDocumentNames),
            // 'academic_documents' => json_encode($academicDocumentFiles),
            'hod_approved' => $request->hod_approved,
            'approval_letter' => $approvalLetterFileName,
        ]);

        return redirect()->route('manageadmission')->with('success', 'Eligibility & Admission Process submitted successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(AdmissionProcess $admissionProces, $id)
    {
        $admission = AdmissionProcess::findOrFail($id);
        // $docNames = is_array($admission->academic_document_names) ? $admission->academic_document_names : json_decode($admission->academic_document_names, true);

        // $docFiles = is_array($admission->academic_documents) ? $admission->academic_documents : json_decode($admission->academic_documents, true);

        // $academicDocuments = [];
        // if (!empty($docFiles) && !empty($docNames)) {
        //     foreach ($docFiles as $index => $file) {
        //         $ext = pathinfo($file, PATHINFO_EXTENSION);
        //         $academicDocuments[] = [
        //             'name' => $docNames[$index] ?? 'Unknown Degree',
        //             'file' => $file,
        //             'path' => asset('public/uploads/Eligibility & Admission(ademic_documents)/' . $file),
        //             'ext' => strtolower($ext),
        //             'isImage' => in_array(strtolower($ext), ['jpg','jpeg','png','gif']),
        //             'isPDF' => strtolower($ext) === 'pdf',
        //         ];
        //     }
        // }
        $feeProof = null;
        if ($admission->fee_payment_proof) {
            $feeExt = pathinfo($admission->fee_payment_proof, PATHINFO_EXTENSION);
            $feeProof = [
                'file' => $admission->fee_payment_proof,
                'path' => asset('public/uploads/Fee payment proof/' . $admission->fee_payment_proof),
                'ext' => strtolower($feeExt),
                'isImage' => in_array(strtolower($feeExt), ['jpg','jpeg','png','gif']),
                'isPDF' => strtolower($feeExt) === 'pdf',
            ];
        }
        $approvalLetter = null;
        if ($admission->hod_approved && $admission->approval_letter) {
            $approvalExt = pathinfo($admission->approval_letter, PATHINFO_EXTENSION);
            $approvalLetter = [
                'file' => $admission->approval_letter,
                'path' => asset('public/uploads/HOD-Dean approval letters/' . $admission->approval_letter),
                'ext' => strtolower($approvalExt),
                'isImage' => in_array(strtolower($approvalExt), ['jpg','jpeg','png','gif']),
                'isPDF' => strtolower($approvalExt) === 'pdf',
            ];
        }

        return view('EligibilityAndAdmission.view', compact('admission',/*'academicDocuments',*/ 'feeProof','approvalLetter'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdmissionProcess $admissionProcess, $id)
    {
        $admission = AdmissionProcess::findOrFail($id);
        // $academicDocumentNames = is_array($admission->academic_document_names) ? $admission->academic_document_names : json_decode($admission->academic_document_names, true);
        // $academicDocuments = is_array($admission->academic_documents) ? $admission->academic_documents : json_decode($admission->academic_documents, true);

        return view('EligibilityAndAdmission.edit', compact('admission'/*, 'academicDocumentNames', 'academicDocuments'*/));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, AdmissionProcess $admissionProcess)
    // {
    //     $admission = AdmissionProcess::findOrFail($request->id);
        
    //     $validator = Validator::make($request->all(), [
    //             'fee_payment_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    //             'academic_document_names' => 'required|array|min:1',
    //             'academic_documents' => 'nullable|array|min:1',
    //             'academic_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    //             'hod_approved' => 'required|in:0,1',
    //             'approval_letter' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    //         ], [
    //             'academic_document_names.required' => 'Please enter at least one academic document name.',
    //         ]);
    //     $validator->after(function ($validator) use ($request, $admission) {
    //         if ($request->hod_approved == 1 && !$request->hasFile('approval_letter') && !$admission->approval_letter) {
    //             $validator->errors()->add('approval_letter', 'Approval letter is required if HOD/Dean has approved your documents.');
    //         }
    //     });
    //     $validator->validate();
    //         $cleanNames = array_filter(
    //         $request->academic_document_names,
    //         fn($name) => !is_null($name) && trim($name) !== ''
    //     );

    //     $update_data = [
    //         'academic_document_names' => json_encode($request->academic_document_names),
    //         'hod_approved' => $request->hod_approved,
    //     ];
    //     if ($request->hasFile('fee_payment_proof')) {
    //         $path = public_path('uploads/Fee payment proof/');
    //         if ($admission->fee_payment_proof && File::exists($path . $admission->fee_payment_proof)) {
    //             File::delete($path . $admission->fee_payment_proof);
    //         }
    //         $file = $request->file('fee_payment_proof');
    //         $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
    //         $file->move($path, $fileName);
    //         $update_data['fee_payment_proof'] = $fileName;
    //     }
    //     $existingDocs = json_decode($admission->academic_documents ?? '[]', true);
    //     $academicDocumentFiles = [];
    //     if ($request->hasFile('academic_documents')) {
    //         $path = public_path('uploads/Eligibility & Admission(ademic_documents)/');
    //         foreach ($request->file('academic_documents') as $index => $file) {
    //             if ($file) {
    //                 if (isset($existingDocs[$index]) && File::exists($path . $existingDocs[$index])) {
    //                     File::delete($path . $existingDocs[$index]);
    //                 }
    //                 $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
    //                 $file->move($path, $fileName);
    //                 $academicDocumentFiles[$index] = $fileName;
    //             } else {
    //                 $academicDocumentFiles[$index] = $existingDocs[$index] ?? null;
    //             }
    //         }
    //     } else {
    //         $academicDocumentFiles = $existingDocs;
    //     }
    //     $update_data['academic_document_names'] = json_encode(array_values($cleanNames));
    //     if ($request->hasFile('approval_letter')) {
    //         $path = public_path('uploads/HOD-Dean approval letters/');
    //         if ($admission->approval_letter && File::exists($path . $admission->approval_letter)) {
    //             File::delete($path . $admission->approval_letter);
    //         }
    //         $file = $request->file('approval_letter');
    //         $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
    //         $file->move($path, $fileName);
    //         $update_data['approval_letter'] = $fileName;
    //     }
    //     $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;
    //     $admission->update($update_data);

    //     return redirect()->route('manageadmission')->with('success', 'Admission details updated successfully!');
    // }
    public function update(Request $request, AdmissionProcess $admissionProcess)
    {
        $admission = AdmissionProcess::findOrFail($request->id);

        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:admission_processes,id',
            'fee_payment_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            // 'academic_document_names' => 'required|array|min:1',
            // 'academic_documents' => 'nullable|array|min:1',
            // 'academic_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'hod_approved' => 'required|in:0,1',
            'approval_letter' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            // 'academic_document_names.required' => 'Please enter at least one academic document name.',
        ]);

        $validator->after(function ($validator) use ($request, $admission) {
            if ($request->hod_approved == 1 && !$request->hasFile('approval_letter') && !$admission->approval_letter) {
                $validator->errors()->add('approval_letter', 'Approval letter is required if HOD/Dean has approved your documents.');
            }
        });

        $validator->validate();

        /*
        $cleanNames = array_filter(
            $request->academic_document_names,
            fn($name) => !is_null($name) && trim($name) !== ''
        );
        */

        $update_data = [
            // 'academic_document_names' => json_encode($request->academic_document_names),
            'hod_approved' => $request->hod_approved,
        ];

        if ($request->hasFile('fee_payment_proof')) {
            $path = public_path('uploads/Fee payment proof/');
            if ($admission->fee_payment_proof && File::exists($path . $admission->fee_payment_proof)) {
                File::delete($path . $admission->fee_payment_proof);
            }
            $file = $request->file('fee_payment_proof');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['fee_payment_proof'] = $fileName;
        }

        /*
        $existingDocs = json_decode($admission->academic_documents ?? '[]', true);
        $academicDocumentFiles = [];

        if ($request->hasFile('academic_documents')) {
            $path = public_path('uploads/Eligibility & Admission(ademic_documents)/');
            foreach ($request->file('academic_documents') as $index => $file) {
                if ($file) {
                    if (isset($existingDocs[$index]) && File::exists($path . $existingDocs[$index])) {
                        File::delete($path . $existingDocs[$index]);
                    }
                    $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $file->move($path, $fileName);
                    $academicDocumentFiles[$index] = $fileName;
                } else {
                    $academicDocumentFiles[$index] = $existingDocs[$index] ?? null;
                }
            }
        } else {
            $academicDocumentFiles = $existingDocs;
        }

        $update_data['academic_document_names'] = json_encode(array_values($cleanNames));
        $update_data['academic_documents'] = json_encode($academicDocumentFiles);
        */

        if ($request->hasFile('approval_letter')) {
            $path = public_path('uploads/HOD-Dean approval letters/');
            if ($admission->approval_letter && File::exists($path . $admission->approval_letter)) {
                File::delete($path . $admission->approval_letter);
            }
            $file = $request->file('approval_letter');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['approval_letter'] = $fileName;
        }

        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;
        $admission->update($update_data);

        return redirect()->route('manageadmission')->with('success', 'Admission details updated successfully!');
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdmissionProcess $admissionProcess)
    {
        //
    }
}
