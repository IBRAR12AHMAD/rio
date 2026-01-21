<?php

namespace App\Http\Controllers;

use App\Models\VisaDocumentChecklist;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class VisaDocumentChecklistController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data                  = $this->checkRole(Auth::user()->role_id);
        $check_all_permission       = $this->checkPermissions('managechecklist-all', $role_data);
        $check_read_permission      = $this->checkPermissions('managechecklist-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission         = $this->checkPermissions('managechecklist-write', $role_data);
          $edit_permission          = $this->checkPermissions('managechecklist-edit', $role_data);
          $delete_permission        = $this->checkPermissions('managechecklist-delete', $role_data);
          if (in_array(Auth::user()->role_id, [1, 11])) {
            $ManageDataAllData = VisaDocumentChecklist::with('sutdentName')->get();
          }else{
            $ManageDataAllData = VisaDocumentChecklist::with('sutdentName')->where('created_by', Auth::user()->id)->get();
          }
        $userHasRecord = VisaDocumentChecklist::where('created_by', Auth::user()->id)->exists();
        return view('visaDocumentChecklist.manage', compact('userHasRecord','ManageDataAllData','write_permission','edit_permission','delete_permission','check_all_permission'));
        }else{
            $error = "403";
            $heading = "Oops! Forbidden";
            $message = "You don't have permission to access this module";
            return view('errors.error',compact('message','error','heading'));
        }
    }
    
    // public function index(Request $request)
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('managechecklist-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('managechecklist-read', $role_data);

    //     if ($check_read_permission || $check_all_permission) {
    //         $write_permission = $this->checkPermissions('managechecklist-write', $role_data);
    //         $edit_permission = $this->checkPermissions('managechecklist-edit', $role_data);
    //         $delete_permission = $this->checkPermissions('managechecklist-delete', $role_data);

    //         if ($request->ajax()) {
    //             $query = VisaDocumentChecklist::with('sutdentName');
    //             if (!in_array(Auth::user()->role_id, [1, 11])) {
    //                 $query->where('created_by', Auth::user()->id);
    //             }
               
    //             return DataTables::of($query)
    //                 ->addIndexColumn()
    //                 ->addColumn('student_name', function ($row) {
    //                     return $row->sutdentName->name ?? 'N/A';
    //                 })
    //                 ->addColumn('all_documents', function ($row) {
    //                     $html = '';
    //                     $files = json_decode($row->checklist_files, true);
    //                     if (!empty($files)) {
    //                         foreach ($files as $key => $file) {
    //                             $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    //                             $path = asset('public/uploads/visa_checklist/' . $file);

    //                             if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
    //                                 $html .= "<a href='{$path}' target='_blank' title='{$key}'>
    //                                             <img src='{$path}' width='40' height='40' style='object-fit:cover; border-radius:4px; margin:2px;' />
    //                                         </a>";
    //                             } elseif ($ext === 'pdf') {
    //                                 $title = ucfirst(str_replace('_', ' ', $key));
    //                                 $html .= "<a href='{$path}' target='_blank' class='btn btn-sm btn-outline-primary' title='{$title}'>
    //                                             <i class='bx bx-file'></i> {$title}
    //                                         </a> ";
    //                             }
    //                         }
    //                     } else {
    //                         $html = '<span class="text-muted">N/A</span>';
    //                     }
    //                     return $html;
    //                 })
    //                 ->addColumn('status', function ($row) {
    //                     return $row->all_files_submitted
    //                         ? '<span class="badge bg-success">All Documents Submitted</span>'
    //                         : '<span class="badge bg-warning text-dark">Document pending</span>';
    //                 })
    //                 ->addColumn('action', function ($row) use ($edit_permission, $check_all_permission) {
    //                     $btn = '<a href="' . route('viewchecklist', $row->id) . '" class="btn btn-info mx-1" style="color:#fff;">
    //                                 <i class="bx bx-show"></i>
    //                             </a>';
    //                     if (($edit_permission || $check_all_permission) && in_array(Auth::user()->role_id, [1, 11])) {
    //                         $btn .= '<a class="btn btn-warning mx-1" style="color:#fff;" href="' . route('editchecklist', $row->id) . '">
    //                                     <i class="bx bx-edit"></i>
    //                                 </a>';
    //                     }
    //                     return $btn;
    //                 })
    //                 ->rawColumns(['all_documents', 'status', 'action'])
    //                 ->make(true);
    //         }

    //         $userHasRecord = VisaDocumentChecklist::where('created_by', Auth::user()->id)->exists();
    //         return view('visaDocumentChecklist.manage', compact(
    //             'write_permission',
    //             'edit_permission',
    //             'delete_permission',
    //             'check_all_permission',
    //             'userHasRecord'
    //         ));
    //     } else {
    //         return view('errors.error', [
    //             'error' => '403',
    //             'heading' => 'Oops! Forbidden',
    //             'message' => "You don't have permission to access this module"
    //         ]);
    //     }
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $checklistItems = [
            'passport' => 'I have a valid passport',
            'accommodation' => 'I have proof of accommodation',
            'financial_means' => 'I have proof of financial means (bank statement, scholarship letter)',
            'photographs' => 'I have passport-sized photographs',
            'application_form' => 'I have completed the visa application form',
            'visa_fee' => 'I have paid the visa fee (upload payment receipt)',
            'health_insurance' => 'I have valid health insurance',
            'booked_flight' => 'I have a booked flight',
        ];
        $visaChecklistRecord = Auth::user()->visaChecklist ?? null;
        $existingFiles = [];
        if ($visaChecklistRecord && $visaChecklistRecord->checklist_files) {
            $existingFiles = json_decode($visaChecklistRecord->checklist_files, true);
        }

        return view('visaDocumentChecklist.add', compact('checklistItems', 'existingFiles', 'visaChecklistRecord'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $checklistItems = [
            'passport' => 'I have a valid passport',
            'accommodation' => 'I have proof of accommodation',
            'financial_means' => 'I have proof of financial means (bank statement, scholarship letter)',
            'photographs' => 'I have passport-sized photographs',
            'application_form' => 'I have completed the visa application form',
            'visa_fee' => 'I have paid the visa fee (upload payment receipt)',
            'health_insurance' => 'I have valid health insurance',
            'booked_flight' => 'I have a booked flight',
        ];
        $request->validate([
            'checklistitems' => 'required|array|min:1',
            'checklistitems.*' => 'string|in:' . implode(',', array_keys($checklistItems)),
        ], [
            'checklistitems.required' => 'Please select at least one checklist item.',
            'checklistitems.array' => 'Invalid checklist items selection.',
            'checklistitems.*.in' => 'Invalid checklist item selected.',
        ]);

        $selectedItems = (array) $request->input('checklistitems', []);
        $fileRules = [];
        foreach ($selectedItems as $itemKey) {
            $fileRules["checklist_files.$itemKey"] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        $request->validate($fileRules, [
            'checklist_files.*.required' => 'Please upload the file for the selected checklist item.',
            'checklist_files.*.file' => 'The uploaded file must be valid.',
            'checklist_files.*.mimes' => 'Only JPG, JPEG, PNG, and PDF formats are allowed.',
            'checklist_files.*.max' => 'Each file must not exceed 5MB in size.',
        ]);

        $user = Auth::user();
        
        $uploadedFiles = [];
        foreach ($selectedItems as $itemKey) {
            if ($request->hasFile("checklist_files.$itemKey")) {
                $file = $request->file("checklist_files.$itemKey");
                $filename = time() . '_' . $itemKey . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/visa_checklist'), $filename);
                $uploadedFiles[] = $filename;
            }
        }

        $application = ApplicationForm::where('created_by', $user->id)->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $allChecklistKeys = array_keys($checklistItems);
        $selectedItems = (array) $request->input('checklistitems', []);
        $allFilesSubmitted = (count(array_diff($allChecklistKeys, $selectedItems)) === 0) ? 1 : 0;
        VisaDocumentChecklist::create([
            'created_by' => $user->id,
            'application_id' => $application->id,
            'checklistitems' => json_encode($selectedItems),
            'checklist_files' => json_encode($uploadedFiles),
            'update_by_admin' => null,
            'all_files_submitted' => $allFilesSubmitted,
        ]);

        return redirect()->route('managechecklist')->with('success', 'Checklist submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(VisaDocumentChecklist $visaDocumentChecklist, $id)
    {
        $checklist_data = VisaDocumentChecklist::findOrFail($id);

        $checklistItems = [
            'passport' => 'I have a valid passport',
            'accommodation' => 'I have proof of accommodation',
            'financial_means' => 'I have proof of financial means (bank statement, scholarship letter)',
            'photographs' => 'I have passport-sized photographs',
            'application_form' => 'I have completed the visa application form',
            'visa_fee' => 'I have paid the visa fee (upload payment receipt)',
            'health_insurance' => 'I have valid health insurance',
            'booked_flight' => 'I have a booked flight',
        ];
        $filesList = json_decode($checklist_data->checklist_files, true);
        $checklistFiles = [];

        if (is_array($filesList)) {
            foreach ($filesList as $filename) {
                foreach ($checklistItems as $key => $label) {
                    if (strpos($filename, $key) !== false) {
                        $checklistFiles[$key] = $filename;
                        break;
                    }
                }
            }
        }

        return view('visaDocumentChecklist.view', compact('checklist_data', 'checklistItems', 'checklistFiles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VisaDocumentChecklist $visaDocumentChecklist, $id)
    {
        $checklist_data = VisaDocumentChecklist::findOrFail($id);
        $checklistItems = [
            'passport' => 'I have a valid passport',
            'accommodation' => 'I have proof of accommodation',
            'financial_means' => 'I have proof of financial means (bank statement, scholarship letter)',
            'photographs' => 'I have passport-sized photographs',
            'application_form' => 'I have completed the visa application form',
            'visa_fee' => 'I have paid the visa fee (upload payment receipt)',
            'health_insurance' => 'I have valid health insurance',
            'booked_flight' => 'I have a booked flight',
        ];

        $selectedItems = json_decode($checklist_data->checklistitems, true) ?: [];
        $filesList = json_decode($checklist_data->checklist_files, true) ?: [];
        $checklistStates = [];
        foreach ($checklistItems as $key => $label) {
            $isChecked = in_array($key, old('checklistitems', $selectedItems));
            $filename = null;

            foreach ($filesList as $file) {
                if (strpos($file, $key) !== false) {
                    $filename = $file;
                    break;
                }
            }
            $filePath = $filename ? asset('public/uploads/visa_checklist/' . $filename) : null;
            $ext = $filename ? pathinfo($filename, PATHINFO_EXTENSION) : null;
            $checklistStates[$key] = [
                'label' => $label,
                'isChecked' => $isChecked,
                'filename' => $filename,
                'filePath' => $filePath,
                'ext' => $ext
            ];
        }
        return view('visaDocumentChecklist.edit', compact('checklist_data','checklistStates'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $checklist = VisaDocumentChecklist::findOrFail($request->id);
        $checklistItems = [
            'passport' => 'I have a valid passport',
            'accommodation' => 'I have proof of accommodation',
            'financial_means' => 'I have proof of financial means (bank statement, scholarship letter)',
            'photographs' => 'I have passport-sized photographs',
            'application_form' => 'I have completed the visa application form',
            'visa_fee' => 'I have paid the visa fee (upload payment receipt)',
            'health_insurance' => 'I have valid health insurance',
            'booked_flight' => 'I have a booked flight',
        ];

        $selectedItems = $request->input('checklistitems', []);
        $checklistFiles = [];
        $fileUploadPath = public_path('uploads/visa_checklist/');

        foreach ($selectedItems as $item) {
            if (!array_key_exists($item, $checklistItems)) {
                return back()->withErrors(['Invalid checklist item selected.'])->withInput();
            }

            $existingFiles = json_decode($checklist->checklist_files, true) ?? [];

            if (!$request->hasFile("checklist_files.$item") && empty($existingFiles[$item])) {
                return back()->withErrors(["checklist_files.$item" => "File required for $checklistItems[$item]."]);
            }

            if ($request->hasFile("checklist_files.$item")) {
                $file = $request->file("checklist_files.$item");
                $ext = $file->getClientOriginalExtension();

                if (!in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'pdf'])) {
                    return back()->withErrors(["checklist_files.$item" => "Invalid file type for $checklistItems[$item]."]);
                }
                $existingFileName = $existingFiles[$item] ?? null;
                if ($existingFileName && File::exists($fileUploadPath . $existingFileName)) {
                    File::delete($fileUploadPath . $existingFileName);
                }
                $fileName = $item . '_' . Str::random(10) . '.' . $ext;
                $file->move($fileUploadPath, $fileName);
                $checklistFiles[$item] = $fileName;
            }
        }
        $existingFiles = json_decode($checklist->checklist_files, true) ?? [];
        $mergedFiles = array_merge($existingFiles, $checklistFiles);

        $checklist->checklistitems = json_encode($selectedItems);
        $checklist->checklist_files = json_encode($mergedFiles);
        $checklist->{in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'} = Auth::user()->id;
        $checklist->save();

        return redirect()->route('managechecklist')->with('success', 'Checklist updated successfully!');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VisaDocumentChecklist $visaDocumentChecklist)
    {
        //
    }
}
