<?php

namespace App\Http\Controllers;

use App\Models\qualification_equivalence;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;

class QualificationEquivalenceController extends Controller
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
            $feetchDataOfEquilance = qualification_equivalence::with('StudentName')->get();
          }else{
            $feetchDataOfEquilance = qualification_equivalence::with('StudentName')->where('created_by', Auth::user()->id)->get();
          }
          $userHasRecord = qualification_equivalence::where('created_by', Auth::user()->id)->exists();
        return view('qualification.manage', compact('feetchDataOfEquilance','userHasRecord','write_permission','edit_permission','delete_permission','check_all_permission'));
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
        return view('qualification.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'academic_level' => 'required|in:undergraduate,masters,phd',
            'equivalence_certificate' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'academic_level.required' => 'Please select your academic level.',
            'equivalence_certificate.required' => 'Please upload your equivalence certificate.',
            'equivalence_certificate.mimes' => 'The certificate must be a file of type: JPG, JPEG, PNG, or PDF.',
            'equivalence_certificate.max' => 'The certificate file must not exceed 5MB.',
        ]);

        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $certificateFileName = null;
        if ($request->hasFile('equivalence_certificate')) {
            $file = $request->file('equivalence_certificate');
            $certificateFileName = $file->getClientOriginalName();
            $file->move(public_path('uploads/Qualification Equivalence Certificates'), $certificateFileName);
        }

        qualification_equivalence::create([
            'created_by' => Auth::id(),
            'application_id' => $application->id,
            'academic_level' => $request->academic_level,
            'equivalence_certificate' => $certificateFileName,
            'update_by_admin' => null,
        ]);

        return redirect()->route('manageequivalence')->with('success', 'Equivalence certificate submitted successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show(qualification_equivalence $qualification_equivalence, $id)
    {
        $equivalence = qualification_equivalence::findOrFail($id);
        return view('qualification.view', compact('equivalence'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(qualification_equivalence $qualification_equivalence, $id)
    {
        $equivalence = qualification_equivalence::findOrFail($id);
        return view('qualification.edit', compact('equivalence'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, qualification_equivalence $qualification_equivalence)
    // {
    //     $equivalence = qualification_equivalence::findOrFail($request->id);

    //     $rules = [
    //         'academic_level' => 'required|in:undergraduate,masters,phd',
    //     ];

    //     $academicLevelChanged = $request->academic_level !== $equivalence->academic_level;
    //     $fileUploaded = $request->hasFile('equivalence_certificate');
    //     if ($academicLevelChanged && !$fileUploaded) {
    //         $rules['equivalence_certificate'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
    //     } elseif ($fileUploaded) {
    //         $rules['equivalence_certificate'] = 'file|mimes:jpg,jpeg,png,pdf|max:5120';
    //     }

    //     $request->validate($rules, [
    //         'academic_level.required' => 'Please select your academic level.',
    //         'equivalence_certificate.required' => 'You must upload a new certificate if academic level is changed.',
    //         'equivalence_certificate.mimes' => 'The certificate must be a file of type: JPG, JPEG, PNG, or PDF.',
    //         'equivalence_certificate.max' => 'The certificate file must not exceed 2MB.',
    //     ]);

    //     if ($fileUploaded) {
    //         $existingFilePath = public_path('uploads/Qualification Equivalence Certificates/' . $equivalence->equivalence_certificate);
    //         if (file_exists($existingFilePath)) {
    //             unlink($existingFilePath);
    //         }

    //         $file = $request->file('equivalence_certificate');
    //         $certificateFileName = $file->getClientOriginalName();
    //         $file->move(public_path('uploads/Qualification Equivalence Certificates'), $certificateFileName);
    //         $equivalence->equivalence_certificate = $certificateFileName;
    //     }

    //     $equivalence->academic_level = $request->academic_level;
    //     if (in_array(Auth::user()->role_id, [1, 11])) {
    //         $equivalence->update_by_admin = Auth::id();
    //     }

    //     $equivalence->save();

    //     return redirect()->route('manageequivalence')->with('success', 'Equivalence record updated successfully.');
    // }
    public function update(Request $request, qualification_equivalence $qualification_equivalence)
    {
        $equivalence = qualification_equivalence::findOrFail($request->id);

        $rules = [
            'academic_level' => 'required|in:undergraduate,masters,phd',
        ];

        $academicLevelChanged = $request->academic_level !== $equivalence->academic_level;
        $fileUploaded = $request->hasFile('equivalence_certificate');

        if ($academicLevelChanged && !$fileUploaded) {
            $rules['equivalence_certificate'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        } elseif ($fileUploaded) {
            $rules['equivalence_certificate'] = 'file|mimes:jpg,jpeg,png,pdf|max:5120';
        }
        $request->validate($rules, [
            'academic_level.required' => 'Please select your academic level.',
            'equivalence_certificate.required' => 'You must upload a new certificate if academic level is changed.',
            'equivalence_certificate.mimes' => 'The certificate must be a file of type: JPG, JPEG, PNG, or PDF.',
            'equivalence_certificate.max' => 'The certificate file must not exceed 5MB.',
        ]);
        $update_data = [
            'academic_level' => $request->academic_level,
        ];

        if ($fileUploaded) {
            $existingFilePath = public_path('uploads/Qualification Equivalence Certificates/' . $equivalence->equivalence_certificate);
            if (file_exists($existingFilePath)) {
                unlink($existingFilePath);
            }
            $file = $request->file('equivalence_certificate');
            $certificateFileName = $file->getClientOriginalName();
            $file->move(public_path('uploads/Qualification Equivalence Certificates'), $certificateFileName);

            $update_data['equivalence_certificate'] = $certificateFileName;
        }
        if (in_array(Auth::user()->role_id, [1, 11])) {
            $update_data['update_by_admin'] = Auth::id();
        }
        qualification_equivalence::where('id', $equivalence->id)->update($update_data);

        return redirect()->route('manageequivalence')->with('success', 'Equivalence record updated successfully.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(qualification_equivalence $qualification_equivalence)
    {
        //
    }
}
