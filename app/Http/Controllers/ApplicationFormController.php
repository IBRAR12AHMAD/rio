<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\City;
use App\Models\User;
use App\Models\State;
use App\Models\campus;
use App\Models\course;
use App\Models\Country;
use App\Models\Faculty;
use App\Models\program;
use App\Models\approval;
use App\Models\department;
use App\Models\university;
use App\Models\approval_log;
use Illuminate\Http\Request;
use App\Models\MeetingCreate;
use App\Models\examdepartment;
use App\Models\inboundprogram;
use App\Traits\TraitFunctions;
use App\Models\ApplicationForm;
use App\Models\ApprovalProcess;
use App\Mail\CreatedNotification;
use App\Models\inbound_department;
use App\Models\inbound_university;
use App\Models\StudentApplication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\FacadesValidator;
use Yajra\DataTables\Facades\DataTables;
use App\Mail\ApprovalRequestNotification;
use Illuminate\Support\Facades\Validator;
use App\Mail\ApplicationAddedNotification;
use App\Mail\AllApprovalRequestNotification;
use App\Mail\ApplicationUpdatedNotification;
use App\Mail\ApplicationRejectedNotification;

class ApplicationFormController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    /* this code is workr befor the adding code of second phase */
    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('studentprofile-all', $role_data);
        $check_read_permission = $this->checkPermissions('studentprofile-read', $role_data);
    
        if ($check_read_permission || $check_all_permission) {
            $write_permission = $this->checkPermissions('studentprofile-write', $role_data);
            $edit_permission = $this->checkPermissions('studentprofile-edit', $role_data);
            $delete_permission = $this->checkPermissions('studentprofile-delete', $role_data);
            $user = Auth::user();
            $userCategory = User::all();
            $declarationValue = ApplicationForm::where('created_by', $user->id)->first();
            $isProfileCreated = !is_null($declarationValue);
            $HiddenstatusHeader = ApplicationForm::get();
            $declarationValue = ApplicationForm::where('created_by', $user->id)->pluck('declaration')->first();
            $isRole10 = $user->role_id === 10;
    
            if ($request->ajax()) {
                if ($user->role_id == 1 || $user->role_id == 11) {
                    $applicationform = ApplicationForm::with(['approval_process', 'createdByUser'])->get();
                    } else {
                    $applicationform = ApplicationForm::where(function ($query) use ($user) {
                        $query->where('created_by', $user->id)
                            ->orWhereHas('approval_process', function ($subQuery) use ($user) {
                                $subQuery->where('receivd_by', $user->id)
                                        ->where('approval_status', 2)
                                        ->where('status', 1);
                            })
                            ->orWhereHas('approval_process', function ($subQuery) use ($user) {
                                $subQuery->where('receivd_by', $user->id)
                                        ->where('approval_status', 1)
                                        ->where('status', 0)
                                        ->where('order_number', 1);
                            })
                            ->orWhere(function ($subQuery) use ($user) {
                                $subQuery->whereHas('approval_process', function ($innerQuery) use ($user) {
                                    $innerQuery->where('receivd_by', $user->id)
                                                ->where('order_number', 1)
                                                ->whereNotNull('status');
                                })
                                ->whereDoesntHave('approval_process', function ($innerQuery) {
                                    $innerQuery->where('status', '<>', 3);
                                });
                            });
                    })->with(['approval_process'])->get();
                }       
                return DataTables::of($applicationform)
                ->addColumn('student_picture', function ($row) {
                    return '<a href="' . asset('public/uploads/studentpicture/' . $row->student_picture) . '" target="_blank">
                                <img src="' . asset('public/uploads/studentpicture/' . $row->student_picture) . '" 
                                     alt="Student Picture" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                            </a>';
                })
                ->addColumn('status', function ($row) use ($user) {
                    $approvalStatus = $row->approval_process->where('application_id', $row->id);
                    $rejectedStatus = $approvalStatus->where('approval_status', 0)->count() > 0;
                    $approvedStatus = $approvalStatus->where('status', 3)->count() > 0;
                    $inProgressStatus = $approvalStatus->where('approval_status', 2)->count() > 0;
            
                    if ($rejectedStatus) {
                        return '<div class="badge bg-danger">Reject</div>';
                    } elseif ($approvedStatus) {
                        return '<div class="badge bg-success">Approved</div>';
                    } elseif ($inProgressStatus) {
                        return '<div class="badge bg-warning">In Progress</div>';
                    }
                    else {
                        return '<div class="badge bg-secondary">Profile Incomplete.</div>';
                    }
                    return '';
                })
                ->addColumn('student_category', function ($row) {
                    $userCategory = $row->createdByUser;

                    if ($userCategory) {
                        if (!empty($userCategory->StudentNo)) {
                            return '<div class="badge bg-primary">Riphah Student</div>';
                        }

                        switch ((int) $userCategory->student_category) {
                            case 1:
                                return '<div class="badge bg-info">International student</div>';
                            case 2:
                                return '<div class="badge bg-success">International mobility</div>';
                            case 3:
                                return '<div class="badge bg-secondary">Statlit student</div>';
                            default:
                                return '<div class="badge bg-danger">Incomplete Profile</div>';
                        }
                    } else {
                        return '<div class="badge bg-danger">Incomplete Profile</div>';
                    }
                })
                ->addColumn('action', function ($row) use ($user, $edit_permission, $check_all_permission) {
                    $buttons = '';
            
                    if ($user->id == $row->created_by) {
                        if ($row->approval_process->where('approval_status', 0)->count() > 0) {
                            if ($edit_permission == 'true' || $check_all_permission == 'true') {
                                $buttons .= '<a href="' . route('editapplicationform', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
                                                <i class="bx bx-edit"></i>
                                            </a>';
                            }
                        } else {
                            $buttons .= '<button class="btn btn-warning mx-1" style="color: #fff;" disabled>
                                            <i class="bx bx-block"></i>
                                         </button>';
                        }
                    }
            
                    if ($edit_permission == 'true' || $check_all_permission == 'true') {
                        $buttons .= '<a href="' . route('viewapplicationform', $row->id) . '" class="btn btn-info mx-1" style="color: #fff;">
                                        <i class="bx bx-show"></i>
                                     </a>';
                    }
            
                    return $buttons;
                })
                ->rawColumns(['student_picture', 'status', 'action','student_category'])
                ->make(true);
            
            }
    
            return view('applicationform.manage', compact('declarationValue', 'isProfileCreated', 'isRole10', 'HiddenstatusHeader', 'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission', 'user'));
        } else {
            $error = "403";
            $heading = "Oops! Forbidden";
            $message = "You don't have permission to access this module";
            return view('errors.error', compact('message', 'error', 'heading'));
        }
    }

    public function fetchStates(Request $request)
    {
        $countryId = $request->input('country_id');
        $states = State::where('country_id', $countryId)->get();
        return response()->json($states);
    }

    public function fetchCities(Request $request)
    {
        $stateId = $request->input('state_id');
        $cities = City::where('state_id', $stateId)->get();
        return response()->json($cities);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        $application = ApplicationForm::where('created_by', Auth::user()->id)->first() ?? new ApplicationForm();
        $selectedCountry = $application->country ? Country::find($application->country) : null;
        $selectedState = $application->state ? State::find($application->state) : null;
        $selectedCity = $application->city ? City::find($application->city) : null;
        $states = $selectedCountry ? State::where('country_id', $selectedCountry->id)->get() : [];
        $cities = $selectedState ? City::where('state_id', $selectedState->id)->get() : [];
        $nationality = Country::where('status', 1)->get();
        $user = Auth::user();
        $userProgramId = $user->program_id;
        $getInboundPrograms = inboundprogram::where('status', 1);
        if (!empty($user->ExtStudentNo) && $user->student_category == 2) {
            $getInboundPrograms = $getInboundPrograms->whereNotIn('program_code', [98, 99]);
        }
        $getInboundPrograms = $getInboundPrograms->get();
        $country_of_issuance = Country::where('status', 1)->get();
        $campuses = campus::where('status', 1)->get();
        $studentNationality = $application->nationality ? country::find($application->nationality)->name : null;

        return view('applicationform.add', compact('nationality', 'country_of_issuance','getInboundPrograms','userProgramId','campuses',
            'application', 'countries', 'states', 'cities', 'selectedCountry', 'selectedState', 'selectedCity','studentNationality'
        ));
    }

    public function storeStep1(Request $request)
    {
        $application = ApplicationForm::where('created_by', Auth::user()->id)->first();

        $validationRules = [
            'student_picture' => $application && $application->student_picture ? 'nullable|file|mimes:jpeg,png,jpg|max:2048' : 'required|file|mimes:jpeg,png,jpg|max:2048',
            'student_name' => 'required',
            'father_name' => 'required',
            'mother_name' => 'required',
            'nationality' => 'required',
            'gender' => 'required|in:male,female',
            'place_of_birth' => 'required|string|max:255',
            'dob' => 'required|date',
            'disability_status' => 'required|in:Yes,No',
            'parent_cnic' => Auth::user()->StudentNo ? 'required|digits:13' : 'nullable|digits:13',
            'current_semester' => 'required',
            'total_credit_hours' => 'required',
            'latest_result' => 'required',
            'disability_description' => $request->disability_status === 'Yes' ? 'required' : 'nullable',
        ];

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
        $validated = $validator->validated();
        $studentPicturePath = $application ? $application->student_picture : null;
        $validated['parent_cnic'] = $validated['parent_cnic'] ?? null;
        $destinationPath = 'uploads/studentpicture/';

        if ($request->hasFile('student_picture')) {
            if ($studentPicturePath && file_exists(public_path($destinationPath . '/' . $studentPicturePath))) {
                unlink(public_path($destinationPath . '/' . $studentPicturePath));
            }

            if (!file_exists(public_path($destinationPath))) {
                mkdir(public_path($destinationPath), 0777, true);
            }

            $originalName = $request->student_picture->getClientOriginalName();
            $extension = $request->student_picture->getClientOriginalExtension();
            $filenameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);
            $filenameWithoutExtension = preg_replace('/[^\w\-]/', '', $filenameWithoutExtension);
            $newFileName = $filenameWithoutExtension . '.' . $extension;
            $filePath = public_path($destinationPath . '/' . $newFileName);
            $counter = 1;

            while (file_exists($filePath)) {
                $newFileName = $filenameWithoutExtension . '_' . $counter . '.' . $extension;
                $filePath = public_path($destinationPath . '/' . $newFileName);
                $counter++;
            }

            $request->student_picture->move(public_path($destinationPath), $newFileName);
            $studentPicturePath = $newFileName;
        }

        try {
            $dob = \Carbon\Carbon::parse($validated['dob'])->format('Y-m-d');
        } catch (\Carbon\Exceptions\InvalidFormatException $e) {
            return response()->json(['error' => 'Invalid date format for date of birth. Please use YYYY-MM-DD format.'], 400);
        }

        if ($validated['disability_status'] == 'No') {
            $validated['disability_description'] = null;
        }
        $application = ApplicationForm::updateOrCreate(
            ['created_by' => Auth::user()->id],
            [
                'student_picture' => $studentPicturePath,
                'student_name' => $validated['student_name'],
                'father_name' => $validated['father_name'],
                'mother_name' => $validated['mother_name'],
                'nationality' => $validated['nationality'],
                'gender' => $validated['gender'],
                'place_of_birth' => $validated['place_of_birth'],
                'dob' => $dob,
                'disability_status' => $validated['disability_status'],
                'parent_cnic' => $validated['parent_cnic'],
                'current_semester' => $validated['current_semester'],
                'total_credit_hours' => $validated['total_credit_hours'],
                'latest_result' => $validated['latest_result'],
                'disability_description' => $validated['disability_status'] === 'Yes' ? $validated['disability_description'] : null,
            ]
        );

        return response()->json(['success' => true, 'nextStep' => route('storeStep2')]);
    }

    public function storeStep2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country' => 'required',
            'city' => 'required',
            'state' => 'required',
            'address' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
    
        $validated = $validator->validated();
        $application = ApplicationForm::updateOrCreate(
            ['created_by' => Auth::user()->id],
            [
                'country' => $validated['country'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'address' => $validated['address'],
            ]
        );
        return response()->json(['success' => true, 'nextStep' => route('storeStep3')]);
    }

    public function storeStep3(Request $request)
    {
        $validator = Validator::make($request->all(), 
            [
                'university_email' => 'required|email',
                'alternative_email' => 'required|email|different:university_email',
                'fixed_phone' => 'nullable',
                'gsm_phone' => 'required|regex:/^\+?\d{10,15}$/',
                'cont_person_name' => 'required',
                'relation_to_applicant' => 'required',
                'home_phone' => 'nullable',
                'gurdian_phone_number' => 'nullable',
                'mobile_phone' => 'required|regex:/^\+?\d{10,15}$/',
            ],
            [
                'gsm_phone.required' => 'Mobile Number is required',
                'mobile_phone.required' => 'Emergency Mobile Phone is required',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }

        $validated = $validator->validated();
        $application = ApplicationForm::where('created_by', Auth::user()->id)->first();
        
        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'No application found for the logged-in user.',
            ], 404);
        }

        $application->update([
            'university_email' => $validated['university_email'],
            'alternative_email' => $validated['alternative_email'] ?? null,
            'fixed_phone' => $validated['fixed_phone'],
            'gsm_phone' => $validated['gsm_phone'] ?? null,
            'cont_person_name' => $validated['cont_person_name'],
            'relation_to_applicant' => $validated['relation_to_applicant'],
            'home_phone' => $validated['home_phone'] ?? null,
            'mobile_phone' => $validated['mobile_phone'] ?? null,
            'gurdian_phone_number' => $validated['gurdian_phone_number'] ?? null,
        ]);

        return response()->json(['success' => true, 'nextStep' => route('storeStep4')]);
    }

    public function storeStep4(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'allergies' => 'nullable',
            'chronic_diseases' => 'nullable',
            'medications_use' => 'nullable',
            'vaccination_date' => 'nullable',
            'visit_date' => 'nullable',
            'spent_operations' => 'nullable',
            'psychological_support' => 'nullable|string|in:yes,no',
            'psychological_details' => $request->psychological_support === 'yes' ? 'required|string' : 'nullable',
            'hand_preference' => 'nullable',
            'if_medical_conditions' => 'nullable',
            'accommodation_in_pak' => 'nullable|string|in:yes,no',
            'accommodation_details' => $request->accommodation_in_pak === 'yes' ? 'required|string' : 'nullable',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
        $validated = $validator->validated();
        $application = ApplicationForm::where('created_by', Auth::user()->id)->first();

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'No application found for the logged-in user.',
            ], 404);
        }
        $validated['accommodation_in_pak'] = $request->input('accommodation_in_pak', 'no');
        if ($validated['accommodation_in_pak'] === 'no') {
            $validated['accommodation_details'] = null;
        }
        $validated['psychological_support'] = $request->input('psychological_support', 'no');
        if ($validated['psychological_support'] === 'no') {
            $validated['psychological_details'] = null;
        }
        $application->update([
            'allergies' => $validated['allergies'] ?? null,
            'chronic_diseases' => $validated['chronic_diseases'] ?? null,
            'medications_use' => $validated['medications_use'] ?? null,
            'vaccination_date' => $validated['vaccination_date'] ?? null,
            'visit_date' => $validated['visit_date'] ?? null,
            'spent_operations' => $validated['spent_operations'] ?? null,
            'psychological_support' => $validated['psychological_support'] ?? null,
            'psychological_details' => $validated['psychological_details'] ?? null,
            'hand_preference' => $validated['hand_preference'] ?? null,
            'if_medical_conditions' => $validated['if_medical_conditions'] ?? null,
            'accommodation_in_pak' => $validated['accommodation_in_pak'] ?? null,
            'accommodation_details' => $validated['accommodation_details'] ?? null,

        ]);
        return response()->json(['success' => true, 'nextStep' => route('storeStep5'),
        ]);
    }

    public function storeStep5(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'has_passport' => 'nullable|in:Yes,No',
            'passport_receipt' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
            'passport_number' => 'nullable|string',
            'pas_isu_date' => 'nullable|date',
            'pas_exp_date' => 'nullable|date',
            'country_of_issuance' => 'nullable|string',
            'province_issuance' => 'nullable|string',
            'embassy_visa' => 'nullable|string',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
        $validated = $validator->validated();
        $application = ApplicationForm::where('created_by', Auth::user()->id)->first();
    
        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'No application found for the logged-in user.',
            ], 404);
        }
    
        if ($validated['has_passport'] === "Yes") {
            if (!empty($application->passport_receipt)) {
                $filePath = public_path('passportReceipt/' . $application->passport_receipt);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $validated['passport_receipt'] = null;
            }
        } elseif ($validated['has_passport'] === "No") {
            $validated['passport_number'] = null;
            $validated['pas_isu_date'] = null;
            $validated['pas_exp_date'] = null;
            $validated['country_of_issuance'] = null;
            $validated['province_issuance'] = null;
            $validated['embassy_visa'] = null;
        } else {
            $validated['has_passport'] = null;
            $validated['passport_receipt'] = null;
            $validated['passport_number'] = null;
            $validated['pas_isu_date'] = null;
            $validated['pas_exp_date'] = null;
            $validated['country_of_issuance'] = null;
            $validated['province_issuance'] = null;
            $validated['embassy_visa'] = null;
        }
    
        if ($request->hasFile('passport_receipt')) {
            $file = $request->file('passport_receipt');
            $originalFilename = $file->getClientOriginalName();
            $file->move(public_path('passportReceipt'), $originalFilename);
            $validated['passport_receipt'] = $originalFilename;
        } else {
            $validated['passport_receipt'] = ($validated['has_passport'] === "No") ? $application->passport_receipt : null;
        }
    
        $application->update($validated);
    
        return response()->json([
            'success' => true,
            'nextStep' => route('storeStep6'),
        ]);
    }

    public function storeStep6(Request $request)
    {
        $application = ApplicationForm::where('created_by', Auth::user()->id)->first();
        $user = Auth::user();

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'No application found for the logged-in user.',
            ], 404);
        }
        if ($user->StudentNo || $user->satellite_student) {
            $requiredFields = [
                'cv', 
                'matric_mark_sheet', 
                'matric_certificate', 
                'intermediate_mark_sheet', 
                'cnic_front', 
                'cnic_back', 
                'transcript',
                'intermediate_mark_certificate'
            ];
            $validationRules = [
                'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'matric_mark_sheet' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'passport' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'photocopy_visa' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'transcript' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'bs_dmc' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'bs_certificate' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'cnic_front' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'cnic_back' => 'nullable|file|mimes:pdf,doc,docx',
                'intermediate_mark_certificate' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'matric_certificate' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'intermediate_mark_sheet' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'attestation_description' => 'nullable',
            ];
        } else {
            $requiredFields = [
                'intermediate_mark_sheet',
                'transcript',
                'intermediate_mark_certificate',
                'passport',
                'statement_of_purpose',
                'recommendation_letter',
                'financial_proof',
                'health_insurance_document',
            ];
            $validationRules = [
                'matric_mark_sheet' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'passport' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'transcript' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'intermediate_mark_certificate' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'matric_certificate' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'intermediate_mark_sheet' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'statement_of_purpose' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'recommendation_letter' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'financial_proof' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'health_insurance_document' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'visa_Travel_document' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ];
        }

        foreach ($requiredFields as $field) {
            if (empty($application->{$field})) {
                $validationRules[$field] = 'required|' . $validationRules[$field];
            }
        }
        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
        $fileFields = array_keys($validationRules);
        $basePath = public_path('uploads/upload-document');
        $uploadedFiles = [];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $originalName = $file->getClientOriginalName();
                $folderPath = $basePath . '/' . $field;

                if (!file_exists($folderPath)) {
                    mkdir($folderPath, 0777, true);
                }

                $filePath = $folderPath . '/' . $originalName;

                if (file_exists($filePath)) {
                    $filename = pathinfo($originalName, PATHINFO_FILENAME);
                    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                    $originalName = $filename . '_' . time() . '.' . $extension;
                }
                $existingFile = $application->{$field};
                if ($existingFile && file_exists($folderPath . '/' . $existingFile)) {
                    unlink($folderPath . '/' . $existingFile);
                }

                $file->move($folderPath, $originalName);
                $uploadedFiles[$field] = $originalName;
            } else {
                $uploadedFiles[$field] = $application->{$field};
            }
        }
        $uploadedFiles['attestation_description'] = $request->input('attestation_description', $application->attestation_description);
        $application->update($uploadedFiles);

        return response()->json([
            'success' => true,
            'nextStep' => route('storeStep7'),
        ]);
    }

    public function storeStep7(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'declaration' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ]);
        }

        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return response()->json([
                'success' => false,
                'errors'  => ['application' => 'No application found for the user.'],
            ]);
        }

        $application->update([
            'declaration'                   => $request->declaration,
            'declaration_date'              => now()->toDateString(),
            'declaration_student_name'      => $request->input('declaration_student_name'),
            'declaration_student_signature' => $request->input('declaration_student_signature'),
            'status'                        => 'submitted',
        ]);

        $creator = Auth::user();

        if ($creator && $creator->email) {
            $this->sendCreationEmailToApplication($creator, $application);
        }

        $approvalHierarchy = Approval::orderBy('order_number')->get();

        if ($approvalHierarchy->isEmpty()) {
            return response()->json([
                'success' => false,
                'errors'  => ['approval' => 'No approval hierarchy found.'],
            ]);
        }

        foreach ($approvalHierarchy as $employee) {
            $receiverId = $employee->user_name;

            $approver = User::find($receiverId);
            if (!$approver) {
                continue;
            }

            $existingApproval = ApprovalProcess::where('application_id', $application->id)
                ->where('receivd_by', $receiverId)
                ->first();

            if ($existingApproval) {
                continue;
            }

            $status = ($employee->order_number == 1) ? 1 : 0;

            $newApproval = ApprovalProcess::create([
                'created_by'      => $creator->id,
                'application_id'  => $application->id,
                'sender_by'       => $creator->id,
                'receivd_by'      => $receiverId,
                'order_number'    => $employee->order_number,
                'approval_status' => 2,
                'status'          => $status,
                'reason'          => '',
            ]);

            if ($status == 1 && $approver->email) {
                $this->sendApprovalRequestEmail($approver, $application);
            }
        }

        return response()->json(['success' => true, 'message' => 'Application submitted successfully.']);
    }
    /**
     * ✅ Send email to application creator
     */
    protected function sendCreationEmailToApplication($user, $application)
    {
        Mail::to($user->email)->send(new CreatedNotification($user, $application));
    }

    /**
     * ✅ Send email to approver
     */
    protected function sendApprovalRequestEmail($approver, $application)
    {
        Mail::to($approver->email)->send(new ApprovalRequestNotification($approver, $application));
    }

    // public function storeStep7(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'declaration' => 'required',
    //     ]);
    
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors(),
    //         ]);
    //     }
    
    //     $application = ApplicationForm::where('created_by', Auth::user()->id)->first();
    
    //     if (!$application) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => ['application' => 'No application found for the user.'],
    //         ]);
    //     }
    //     $application->update([
    //         'declaration' => $request->input('declaration', null),
    //     ]);
    //     $user = Auth::user();
    //     $senderId = $user->id;
    //     $approvalHierarchy = approval::get();
    //     foreach ($approvalHierarchy as $employeeInHierarchy) {
    //         $receiverId = $employeeInHierarchy->user_name;
    //         $existingApproval = ApprovalProcess::where('application_id', $application->id)
    //             ->where('receivd_by', $receiverId)
    //             ->first();
            
    //         if (!$existingApproval) {
    //             $orderNumber = $employeeInHierarchy->order_number;
    //             $status = ($orderNumber == 1) ? 1 : 0;
    
    //             $abc = ApprovalProcess::create([
    //                'created_by' => $user->id,
    //                 'application_id' => $application->id,
    //                 'sender_by' => $senderId,
    //                 'receivd_by' => $receiverId,
    //                 'order_number' => $orderNumber,
    //                 'approval_status' => 2,
    //                 'status' => $status,
    //                 'reason' => '',
    //             ]); 
    //         }
    //         $senderId = $receiverId;
    //     }
    //     return response()->json(['success' => true]);
    // }

    ////////////////////////////////// NEW TABS STORE DATA  FOR INBOUND STUDENTS //////////////////////////////// 
    public function storeStep8(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'program_applying_for' => 'required',
            'previous_educational_qualification' => 'required',
            'last_institution_attended' => 'required',
            'country_of_last_lnstitution' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
    
        $validated = $validator->validated();
        $application = ApplicationForm::updateOrCreate(
            ['created_by' => Auth::user()->id],
            [
                'program_applying_for' => $validated['program_applying_for'],
                'previous_educational_qualification' => $validated['previous_educational_qualification'],
                'last_institution_attended' => $validated['last_institution_attended'],
                'country_of_last_lnstitution' => $validated['country_of_last_lnstitution'],
            ]
        );
        return response()->json(['success' => true, 'nextStep' => route('storeStep9')]);
    }

    public function storeStep9(Request $request)
    {
        $application = ApplicationForm::where('created_by', Auth::user()->id)->first();

        $validationRules = [
            'native_language' => 'required',
            'other_languages_spoken' => 'nullable',
            'english_proficiency_level' => 'required',
            'language_proficiency_test' => 'required',
            'language_test_score' => $request->language_proficiency_test === 'Yes' ? 'required' : 'nullable',
            'language_proficiency_letter' => ($request->language_proficiency_test === 'Yes' && !$application?->language_proficiency_letter)
                ? 'required|file|mimes:pdf,doc,docx|max:5120'
                : 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ];
        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
        $validated = $validator->validated();
        $fileName = $application?->language_proficiency_letter;

        if ($request->hasFile('language_proficiency_letter')) {
            $uploadPath = public_path('uploads/language-proficiency-letter');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            if ($fileName && file_exists($uploadPath . '/' . $fileName)) {
                unlink($uploadPath . '/' . $fileName);
            }
            $file = $request->file('language_proficiency_letter');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $fileName);
        }
        if ($request->language_proficiency_test === 'No' && $application) {
            if ($fileName && file_exists(public_path('uploads/language-proficiency-letter/' . $fileName))) {
                unlink(public_path('uploads/language-proficiency-letter/' . $fileName));
            }
            $fileName = null;
        }
        $application = ApplicationForm::updateOrCreate(
            ['created_by' => Auth::user()->id],
            [
                'native_language' => $validated['native_language'],
                'other_languages_spoken' => $validated['other_languages_spoken'],
                'english_proficiency_level' => $validated['english_proficiency_level'],
                'language_proficiency_test' => $validated['language_proficiency_test'],
                'language_test_score' => $validated['language_proficiency_test'] === 'Yes' ? $validated['language_test_score'] : null,
                'language_proficiency_letter' => $fileName,
            ]
        );

        return response()->json([
            'success' => true,
            'nextStep' => route('storeStep10'),
        ]);
    }
    
    public function storeStep10(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'degree_level' => 'required',
            'desired_faculty' => 'nullable',
            'preferred_campus' => 'nullable',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }
    
        $validated = $validator->validated();
        $application = ApplicationForm::updateOrCreate(
            ['created_by' => Auth::user()->id],
            [
                'degree_level' => $validated['degree_level'],
                'desired_faculty' => $validated['desired_faculty'] ?? null,
                'preferred_campus' => $validated['preferred_campus'] ?? null,
            ]
        );
        return response()->json(['success' => true, 'nextStep' => route('storeStep11')]);
    }

    public function storeStep11(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'declaration' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ]);
        }

        $application = ApplicationForm::where('created_by', Auth::id())->first();

        if (!$application) {
            return response()->json([
                'success' => false,
                'errors'  => ['application' => 'No application found for the user.'],
            ]);
        }

        $application->update([
            'declaration'                   => $request->declaration,
            'declaration_date'              => now()->toDateString(),
            'declaration_student_name'      => $request->input('declaration_student_name'),
            'declaration_student_signature' => $request->input('declaration_student_signature'),
            'status'                        => 'submitted',
        ]);

        $creator = Auth::user();

        if ($creator && $creator->email) {
            $this->sendCreationEmailToApplication($creator, $application);
        }

        // ✅ Step 4: Approval Hierarchy
        $approvalHierarchy = Approval::orderBy('order_number')->get();

        if ($approvalHierarchy->isEmpty()) {
            return response()->json([
                'success' => false,
                'errors'  => ['approval' => 'No approval hierarchy found.'],
            ]);
        }

        foreach ($approvalHierarchy as $employee) {
            $receiverId = $employee->user_name;

            $approver = User::find($receiverId);
            if (!$approver) {
                continue;
            }

            $existingApproval = ApprovalProcess::where('application_id', $application->id)
                ->where('receivd_by', $receiverId)
                ->first();

            if ($existingApproval) {
                continue;
            }

            $status = ($employee->order_number == 1) ? 1 : 0;

            $newApproval = ApprovalProcess::create([
                'created_by'      => $creator->id,
                'application_id'  => $application->id,
                'sender_by'       => $creator->id,
                'receivd_by'      => $receiverId,
                'order_number'    => $employee->order_number,
                'approval_status' => 2,
                'status'          => $status,
                'reason'          => '',
            ]);

            if ($status == 1 && $approver->email) {
                $this->sendApprovalRequestEmail($approver, $application);
            }
        }

        return response()->json(['success' => true, 'message' => 'Application submitted successfully.']);
    }
    ///////////////////////////////////////////// END NEW TABS STORE DATA  FOR INBOUND STUDENTS ////////////////////////////////////////
    public function deleteApplication(Request $request)
    {
        $userId = Auth::user()->id;
    
        try {
            $deleted = ApplicationForm::where('created_by', $userId)->delete();
            if ($deleted) {
                return response()->json(['success' => true, 'message' => 'Application deleted successfully.']);
            }
            return response()->json(['success' => false, 'message' => 'No application found to delete.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function view(ApplicationForm $applicationForm, Request $request, $id)
    {
        $user = Auth::user();
        $users = User::where('status', 1)->get();
  	    $nationality = Country::where('status', 1)->get();
        $country_of_issuance = Country::where('status', 1)->get();
        $application = ApplicationForm::with('countryName', 'stateName', 'cityName')->findOrFail($id);
        $applicationCreator = User::find($application->created_by);
        $declarationValue = ApplicationForm::where('created_by', $user->id)->pluck('declaration')->first();
        $approvalprocess = ApprovalProcess::get();
        $approvallog = approval_log::where('application_id', $application->id)->with(['receivedBy', 'createdBy'])->get();
        // dd($approvallog);
        $approvals = approval::with('user')->get();
        // $approvalprocessname = ApprovalProcess::where('application_id', $application->id)
        // ->with('receivedBy')->get();

        $approvalprocess = ApprovalProcess::where('application_id', $application->id)->get();
        $approvalAtOrderNumber = ApprovalProcess::where('receivd_by', $user->id)->where('application_id', $application->id)->where('approval_status', 2)->exists();
        $FetchStudentApplication = StudentApplication::where('student_profile_id', $application->id)->first();
        if ($FetchStudentApplication) {
            if ($FetchStudentApplication->program) {
                $eligibilityCriteria = $FetchStudentApplication->program->define_eligibility_criteria ?? 'N/A';
            } elseif ($FetchStudentApplication->inboundprogram) {
                $eligibilityCriteria = $FetchStudentApplication->inboundprogram->define_eligibility_criteria ?? 'N/A';
            } else {
                $eligibilityCriteria = 'N/A';
            }
        } else {
            $eligibilityCriteria = 'N/A';
        }
        $hiddenApplicationsection = ApprovalProcess::where('application_id', $application->id)->where('order_number', 1)->where('approval_status', 1)->first();
        $showtoAdmin = ApprovalProcess::where('receivd_by', $user->id)->where('order_number', 1)->where('approval_status', 1)->where('application_id', $application->id)->first();
        $showApprovalTableAtOrderOneForUser = ApprovalProcess::where('order_number', 1)->where('application_id', $application->id)->where(function ($query) use ($user) {$query->where('receivd_by', $user->id)->orWhere('created_by', $user->id);})->exists();
        $courseIds = json_decode($FetchStudentApplication->course_id ?? '[]', true) ?? [];
        $courses = course::whereIn('id', $courseIds)->pluck('course_name');
        $examsectionshow = approval::where('status', 1)->where('add_to_google_calendar', 1)->where('user_name', $user->id)->first();
        $examDocuments = examdepartment::where('applicationform_id', $id)->get();
        $meetingcreate = MeetingCreate::where('student_application_id', $id)->first();
        $interviewdetails = MeetingCreate::where('student_application_id', $id)->first();
        // dd($studentUploadFiles);
        $examDocumentsLabels = [];
        $examDocumentsFiles = [];

        // if ($examDocuments) {
        //     $examDocumentsLabels = json_decode($examDocuments->document_label, true) ?? [];
        //     $examDocumentsFiles = json_decode($examDocuments->document_name, true) ?? [];
        //     $maxLength = max(count($examDocumentsLabels), count($examDocumentsFiles));
        //     $examDocumentsLabels = array_pad($examDocumentsLabels, $maxLength, '');
        //     $examDocumentsFiles = array_pad($examDocumentsFiles, $maxLength, '');
        // }
        $hasEmployeeId = !empty($user->employee_id);
        return view('applicationform.view', compact('meetingcreate','courses','users','applicationCreator', 'showApprovalTableAtOrderOneForUser','showtoAdmin','application','examDocuments','hiddenApplicationsection','FetchStudentApplication','eligibilityCriteria','declarationValue','user','approvalprocess','approvals','examsectionshow','approvalAtOrderNumber','approvallog','examDocumentsLabels','examDocumentsFiles','hasEmployeeId','interviewdetails'))->with('applicationForm', $application);
    }

    public function getDepartments(Request $request)
    {
        $validated = $request->validate([
            'university_id' => 'required',
        ]);
        $user = Auth::user();
        if ($user->StudentNo || $user->satellite_student) {
            $departments = department::where('university_id', $request->university_id)->where('status', 1)->get();
        }else{
            $departments = inbound_department::where('university_id', $request->university_id)->where('status', 1)->get();
        }
        return response()->json($departments);
    }

    public function getCourses(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
        ]);
            $courses = course::where('program_id', $request->program_id)->where('status', 1)->get();
     
        return response()->json($courses);
    }

    public function getPrograms(Request $request)
    {
        $user = Auth::user(); 
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
        ]);
        if($user->StudentNo || $user->satellite_student)
        {
            $programs = Program::where('dept_id', $request->department_id)->where('status', 1)->get(['id', 'prog_name', 'define_eligibility_criteria']);
        }else{
            $programs = inboundprogram::where('department_id', $request->department_id)->where('status', 1);
            if ($user->student_category == 2) {
                $programs = $programs->whereNotIn('id', [98, 99]);
            }
            $programs = $programs->get(['id', 'name', 'define_eligibility_criteria']);
        }
        return response()->json($programs);
    }
    
    public function validateEligibility(Request $request)
    {
        $user = Auth::user();
        $userCgpa = $user->CGPA;
    
        if ($user->StudentNo || $user->satellite_student) {
            $program = program::find($request->id);
            if ($program) {
                $eligibilityCriteria = $program->define_eligibility_criteria ?? 'No eligibility criteria defined for this program.';
                $requiredCgpa = $program->cgpa;
                $courses = [];
    
                if ($userCgpa >= $requiredCgpa) {
                    $courses = course::where('program_id', $program->id)->where('status', 1)->get();
    
                    return response()->json([
                        'eligible' => true,
                        'criteria' => $eligibilityCriteria,
                        'courses' => $courses,
                    ], 200);
                } else {
                    return response()->json([
                        'eligible' => false,
                        'criteria' => $eligibilityCriteria,
                        'required_cgpa' => $requiredCgpa,
                        'message' => 'You are not eligible for this program.',
                    ], 200);
                }
            }
        } elseif ($user->ExtStudentNo && !$user->StudentNo && !$user->satellite_student) {
            $program = inboundprogram::find($request->id);
            $applicationForm = applicationform::where('created_by', $user->id)->first();
            $currentsmester = $applicationForm ? $applicationForm->current_semester : null;
    
            if ($program) {
                $eligibilityCriteria = $program->define_eligibility_criteria ?? 'No eligibility criteria defined for this program.';
                $requiredCgpa = $program->program_criteria;
                if ($currentsmester == 1 || $currentsmester >= 8) {
                    return response()->json([
                        'eligible' => false,
                        'criteria' => $eligibilityCriteria,
                        'message' => 'You are not eligible because your current semester does not meet the eligibility criteria.',
                    ], 200);
                }
    
                if ($userCgpa >= $requiredCgpa) {
                    return response()->json([
                        'eligible' => true,
                        'criteria' => $eligibilityCriteria,
                        'inbound_university' => inbound_university::where('id', $program->university_id)->where('status', 1)->first(),
                        'inbound_department' => inbound_department::where('id', $program->department_id)->where('status', 1)->first(),
                        'inbound_program' => $program,
                    ], 200);
                } else {
                    return response()->json([
                        'eligible' => false,
                        'criteria' => $eligibilityCriteria,
                        'required_cgpa' => $requiredCgpa,
                        'message' => 'You are not eligible for this inbound program.',
                    ], 200);
                }
            }
        }
    
        return response()->json([
            'eligible' => false,
            'message' => 'Invalid program selected.',
        ], 400);
    }
    
    public function fetchStatesOnEdit(Request $request)
    {
        $countryId = $request->input('country_id');
        $states = state::where('country_id', $countryId)->get();
        return response()->json($states);
    }

    public function fetchCitiesOnEdit(Request $request)
    {
        $stateId = $request->input('state_id');
        $cities = city::where('state_id', $stateId)->get();
        return response()->json($cities);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ApplicationForm $applicationForm, $id)
    {
        $user = Auth::user();
        $universities = collect();
        if ($user->StudentNo || $user->satellite_student) {
            $universities = University::where('status', 1)->get();
        } elseif ($user->ExtStudentNo) {
            $universities = inbound_university::where('status', 1)->get();
        }
    
        $countries = Country::where('status', 1)->get();
        $nationality = Country::where('status', 1)->get();
        $country_of_issuance = Country::where('status', 1)->get();
    
        $application = ApplicationForm::with(['countryName', 'stateName', 'cityName'])->findOrFail($id);
        
        // dd($userNationality);
        $states = collect();
        $cities = collect();
    
        if ($application->countryName) {
            $states = State::where('country_id', $application->countryName->id)->get();
        }
        if ($application->stateName) {
            $cities = City::where('state_id', $application->stateName->id)->get();
        }
    
        $hiddenApplicationsectionEdit = ApprovalProcess::where('application_id', $application->id)->where('order_number', 1)->where('approval_status', 1)->first();
        $studentApplication = StudentApplication::where('student_profile_id', $application->id)->where('created_by', $user->id)->first();
    
        $selectedCourses = collect();
        $departments = collect();
        $programs = collect();
        $eligibilityCriteria = 'N/A';
    
        if ($studentApplication) {
            if ($user->StudentNo || $user->satellite_student) {
                $departments = department::where('university_id', $studentApplication->university_id)->where('status', 1)->get();
                $programs = program::where('dept_id', $studentApplication->department_id)->where('status', 1)->get();
            }else{
                $departments = inbound_department::where('university_id', $studentApplication->university_id)->where('status', 1)->get();
                $programs = inboundprogram::where('department_id', $studentApplication->department_id)->where('status', 1)->get();
            }
            if (!$eligibilityCriteria || $eligibilityCriteria == 'N/A') {
                $firstProgram = $programs->first();
                $eligibilityCriteria = $firstProgram ? $firstProgram->define_eligibility_criteria : 'N/A';
            }
        }
        if ($studentApplication && $studentApplication->program) {
            $eligibilityCriteria = $studentApplication->program->define_eligibility_criteria ?? 'N/A';
        }
        $selectedCourseIds = $studentApplication && $studentApplication->course_id
            ? json_decode($studentApplication->course_id, true)
            : [];
    
        if (!empty($selectedCourseIds)) {
            $selectedCourses = course::where('status', 1)->whereIn('id', $selectedCourseIds)->get();
        }
    
        $userProgramId = $user->program_id;
        $getInboundPrograms = inboundprogram::where('status', 1);
    
        if (!empty($user->ExtStudentNo) && $user->student_category == 2) {
            $getInboundPrograms = $getInboundPrograms->whereNotIn('program_code', [98, 99]);
        }
    
        $getInboundPrograms = $getInboundPrograms->get();
        $getnationality = ApplicationForm::where('created_by', $user->id)->first();
        $checkNationality = $getnationality ? $getnationality->nationalName->name : null;
        $campuses = campus::where('status', 1)->get();
    
        return view('applicationform.edit', compact(
            'selectedCourseIds', 'selectedCourses', 'eligibilityCriteria', 'country_of_issuance', 'getInboundPrograms', 'userProgramId','checkNationality',
            'application', 'nationality', 'countries', 'universities', 'departments','campuses',
            'programs', 'studentApplication', 'hiddenApplicationsectionEdit', 'states', 'cities'
        ));
    }
    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request)
    // {
    //     $application = ApplicationForm::find($request->id);
        
    //     $user = Auth::user();
    //     $studentApplication = StudentApplication::where('student_profile_id', $application->id)->where('created_by', $user->id)->first();
        
    //     if ($user->ExtStudentNo) {
    //         $selectedProgram = inboundprogram::find($request->program_id);
    //     } else {
    //         $selectedProgram = program::find($request->program_id);
    //     }
        
    //     if ($studentApplication) {
    //         if (!$selectedProgram) {
    //             return redirect()->back()->withErrors(['program_id' => 'Invalid program selected.'])->withInput();
    //         }

    //         if ($user->CGPA < $selectedProgram->cgpa) {
    //             return redirect()->back()->withErrors([
    //                 'program_id' => "You are not eligible for this program. The required CGPA for this program is {$selectedProgram->cgpa}."
    //             ])->withInput();
    //         }
    //     }

    //     $passportReceiptFilename = $application->passport_receipt ?? null;
    //     if ($request->hasFile('passport_receipt')) {
    //         $file = $request->file('passport_receipt');
    //         $filename = $file->getClientOriginalName();
    //         $file->move(public_path('passportReceipt'), $filename);
    //         $passportReceiptFilename = $filename;
    //     }

    //     $fileFields = [
    //         'student_picture', 'cv', 'matric_mark_sheet', 'passport', 'photocopy_visa', 'transcript', 
    //         'bs_dmc', 'bs_certificate', 'cnic_front', 'cnic_back', 
    //         'intermediate_mark_certificate', 'matric_certificate', 'intermediate_mark_sheet',
    //         'statement_of_purpose', 'recommendation_letter', 'financial_proof', 
    //         'health_insurance_document', 'visa_Travel_document', 'language_proficiency_letter'
    //     ];

    //     $uploadedFiles = [];

    //     foreach ($fileFields as $field) {
    //         if ($request->hasFile($field)) {
    //             $destinationPath = $field === 'student_picture' 
    //                 ? public_path('uploads/studentpicture') 
    //                 : public_path('uploads/upload-document/' . $field);

    //             $file = $request->file($field);
    //             $originalName = $file->getClientOriginalName();
    //             $filenameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);
    //             $extension = $file->getClientOriginalExtension();
    //             $filenameWithoutExtension = preg_replace('/[^\w\-]/', '', $filenameWithoutExtension);
    //             $newFileName = $filenameWithoutExtension . '.' . $extension;
    //             $filePath = $destinationPath . '/' . $newFileName;
    //             $counter = 1;

    //             while (file_exists($filePath)) {
    //                 $newFileName = $filenameWithoutExtension . '_' . $counter . '.' . $extension;
    //                 $filePath = $destinationPath . '/' . $newFileName;
    //                 $counter++;
    //             }

    //             if (!file_exists($destinationPath)) {
    //                 mkdir($destinationPath, 0777, true);
    //             }

    //             $oldFilePath = $field === 'student_picture' 
    //                 ? public_path('uploads/studentpicture/' . $application->$field) 
    //                 : public_path('uploads/upload-document/' . $field . '/' . $application->$field);

    //             if (!empty($application->$field) && file_exists($oldFilePath)) {
    //                 unlink($oldFilePath);
    //             }

    //             $file->move($destinationPath, $newFileName);
    //             $uploadedFiles[$field] = $newFileName;
    //         }
    //     }

    //     $update_data = [
    //         'student_name' => $request->student_name,
    //         'father_name' => $request->father_name,
    //         'mother_name' => $request->mother_name,
    //         'nationality' => $request->nationality,
    //         'gender' => $request->gender,
    //         'place_of_birth' => $request->place_of_birth,
    //         'dob' => $request->dob,
    //         'disability_status' => $request->disability_status,
    //         'country' => $request->country,
    //         'state' => $request->state,
    //         'city' => $request->city,
    //         'address' => $request->address,
    //         'university_email' => $request->university_email,
    //         'alternative_email' => $request->alternative_email,
    //         'fixed_phone' => $request->fixed_phone ?: null,
    //         'gsm_phone' => $request->gsm_phone,
    //         'cont_person_name' => $request->cont_person_name,
    //         'relation_to_applicant' => $request->relation_to_applicant,
    //         'home_phone' => $request->home_phone ?: null,
    //         'mobile_phone' => $request->mobile_phone,
    //         'allergies' => $request->allergies ?: null,
    //         'chronic_diseases' => $request->chronic_diseases ?: null,
    //         'medications_use' => $request->medications_use ?: null,
    //         'vaccination_date' => $request->vaccination_date ?: null,
    //         'visit_date' => $request->visit_date ?: null,
    //         'spent_operations' => $request->spent_operations ?: null,
    //         'psychological_support' => $request->psychological_support,
    //         'hand_preference' => $request->hand_preference,
    //         'parent_cnic' => $request->parent_cnic,
    //         'current_semester' => $request->current_semester ?: null,
    //         'total_credit_hours' => $request->total_credit_hours ?: null,
    //         'latest_result' => $request->latest_result ?: null,
    //         'gurdian_phone_number' => $request->gurdian_phone_number ?: null,
    //         'if_medical_conditions' => $request->if_medical_conditions ?: null,
    //         'disability_description' => $request->disability_description,
    //         'has_passport' => $request->has_passport,
    //         'attestation_description' => $request->attestation_description,
    //         'program_applying_for' => $request->program_applying_for,
    //         'previous_educational_qualification' => $request->previous_educational_qualification,
    //         'last_institution_attended' => $request->last_institution_attended,
    //         'country_of_last_lnstitution' => $request->country_of_last_lnstitution,
    //         'native_language' => $request->native_language,
    //         'other_languages_spoken' => $request->other_languages_spoken,
    //         'english_proficiency_level' => $request->english_proficiency_level,
    //         'language_proficiency_test' => $request->language_proficiency_test,
    //         'language_test_score' => $request->language_proficiency_test === "No" ? null : ($request->language_test_score ?: null),
    //         'degree_level' => $request->degree_level,
    //         'desired_faculty' => $request->desired_faculty,
    //         'preferred_campus' => $request->preferred_campus,            
    //         'declaration' => $request->declaration,
    //         'declaration_student_name' => $request->declaration_student_name,
    //         'declaration_student_signature' => $request->declaration_student_signature,
    //         'declaration_date' => $request->declaration_date,           
    //         'psychological_details' => $request->psychological_details,
    //         'accommodation_in_pak' => $request->accommodation_in_pak,
    //         'accommodation_details' => $request->accommodation_details,
    //     ];

    //     foreach ($uploadedFiles as $field => $filename) {
    //         $update_data[$field] = $filename;
    //     }

    //     if ($request->has_passport === "Yes") {
    //         $update_data = array_merge($update_data, [
    //             'passport_number' => $request->passport_number,
    //             'pas_isu_date' => $request->pas_isu_date,
    //             'pas_exp_date' => $request->pas_exp_date,
    //             'country_of_issuance' => $request->country_of_issuance,
    //             'province_issuance' => $request->province_issuance,
    //             'embassy_visa' => $request->embassy_visa,
    //             'passport_receipt' => null,
    //         ]);
    //     } else {
    //         $update_data['passport_receipt'] = $passportReceiptFilename;
    //         $update_data['passport_number'] = null;
    //         $update_data['pas_isu_date'] = null;
    //         $update_data['pas_exp_date'] = null;
    //         $update_data['country_of_issuance'] = null;
    //         $update_data['province_issuance'] = null;
    //         $update_data['embassy_visa'] = null;
    //     }

    //     if ($request->disability_status === "No") {
    //         $update_data['disability_status'] = "No";
    //         $update_data['disability_description'] = null;
    //     }

    //     if ($request->language_proficiency_test === "No") {
    //         $update_data['language_test_score'] = null;
    //         $update_data['language_proficiency_letter'] = null;
    //     } else {
    //         $update_data['language_proficiency_letter'] = $uploadedFiles['language_proficiency_letter'] ?? $application->language_proficiency_letter;
    //     }

    //     if ($request->psychological_support === "no") {
    //         $update_data['psychological_support'] = "no";
    //         $update_data['psychological_details'] = null;
    //     }

    //     if ($request->accommodation_in_pak === 'no') {
    //         $update_data['accommodation_details'] = null;
    //     }

    //     $decimalFields = ['language_test_score', 'latest_result', 'total_credit_hours', 'current_semester'];
    //     foreach ($decimalFields as $field) {
    //         if (isset($update_data[$field]) && ($update_data[$field] === 'null' || $update_data[$field] === '')) {
    //             $update_data[$field] = null;
    //         }
    //     }

    //     ApplicationForm::where('id', $application->id)->where('created_by', Auth::user()->id)->update($update_data);

    //     $studentApplication = StudentApplication::where('student_profile_id', $application->id)
    //         ->where('created_by', Auth::user()->id)
    //         ->first();

    //     if ($studentApplication) {
    //         $newCourses = is_array($request->course_id) ? array_values($request->course_id) : [];
    //         $user = Auth::user();
            
    //         $studentApplicationData = [
    //             'university_id' => $request->university_id,
    //             'department_id' => $request->department_id,
    //             'program_id' => $request->program_id,
    //         ];

    //         if ($user->StudentNo || $user->satellite_student) {
    //             $studentApplicationData['course_id'] = !empty($newCourses) ? json_encode($newCourses) : null;
    //         } else {
    //             $studentApplicationData['course_id'] = null;
    //         }

    //         $studentApplication->update($studentApplicationData);
    //     }

    //     $approval = ApprovalProcess::where('application_id', $application->id)
    //         ->where('status', 2)
    //         ->where('approval_status', 0)
    //         ->first();

    //     if ($approval) {
    //         $approval->update([
    //             'status' => 1,
    //             'approval_status' => 2,
    //             'rejection_remarks' => $request->rejection_remarks,
    //         ]);

    //         $fetchreasonfromapprovalprocess = ApprovalProcess::where('created_by', Auth::user()->id)
    //             ->where('application_id', $application->id)
    //             ->where('status', 1)
    //             ->where('approval_status', 2)
    //             ->pluck('reason')
    //             ->first();

    //         approval_log::create([
    //             'created_by' => Auth::user()->id,
    //             'application_id' => $application->id,
    //             'order_number' => $approval->order_number,
    //             'sender_by' => $approval->sender_by,
    //             'receivd_by' => $approval->receivd_by,
    //             'approval_status' => 2,
    //             'status' => 1,
    //             'reason' => $fetchreasonfromapprovalprocess,
    //             'rejection_remarks' => $request->rejection_remarks,
    //         ]);

    //         return redirect()->route('managestudentprofile')->with('success', 'Application updated successfully.');
    //     }

    //     return redirect()->route('managestudentprofile')->with('success', 'Application updated successfully.');
    // }

    public function update(Request $request)
    {
        $application = ApplicationForm::find($request->id);
        $user = Auth::user();

        $studentApplication = StudentApplication::where('student_profile_id', $application->id)
            ->where('created_by', $user->id)
            ->first();

        if ($user->ExtStudentNo) {
            $selectedProgram = inboundprogram::find($request->program_id);
        } else {
            $selectedProgram = program::find($request->program_id);
        }

        if ($studentApplication) {
            if (!$selectedProgram) {
                return redirect()->back()->withErrors(['program_id' => 'Invalid program selected.'])->withInput();
            }

            if ($user->CGPA < $selectedProgram->cgpa) {
                return redirect()->back()->withErrors([
                    'program_id' => "You are not eligible for this program. The required CGPA for this program is {$selectedProgram->cgpa}."
                ])->withInput();
            }
        }

        $passportReceiptFilename = $application->passport_receipt ?? null;
        if ($request->hasFile('passport_receipt')) {
            $file = $request->file('passport_receipt');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('passportReceipt'), $filename);
            $passportReceiptFilename = $filename;
        }

        $fileFields = [
            'student_picture', 'cv', 'matric_mark_sheet', 'passport', 'photocopy_visa', 'transcript',
            'bs_dmc', 'bs_certificate', 'cnic_front', 'cnic_back',
            'intermediate_mark_certificate', 'matric_certificate', 'intermediate_mark_sheet',
            'statement_of_purpose', 'recommendation_letter', 'financial_proof',
            'health_insurance_document', 'visa_Travel_document', 'language_proficiency_letter'
        ];

        $uploadedFiles = [];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $destinationPath = $field === 'student_picture'
                    ? public_path('uploads/studentpicture')
                    : public_path('uploads/upload-document/' . $field);

                $file = $request->file($field);
                $originalName = $file->getClientOriginalName();
                $filenameWithoutExtension = pathinfo($originalName, PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $filenameWithoutExtension = preg_replace('/[^\w\-]/', '', $filenameWithoutExtension);
                $newFileName = $filenameWithoutExtension . '.' . $extension;
                $filePath = $destinationPath . '/' . $newFileName;
                $counter = 1;

                while (file_exists($filePath)) {
                    $newFileName = $filenameWithoutExtension . '_' . $counter . '.' . $extension;
                    $filePath = $destinationPath . '/' . $newFileName;
                    $counter++;
                }

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                $oldFilePath = $field === 'student_picture'
                    ? public_path('uploads/studentpicture/' . $application->$field)
                    : public_path('uploads/upload-document/' . $field . '/' . $application->$field);

                if (!empty($application->$field) && file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }

                $file->move($destinationPath, $newFileName);
                $uploadedFiles[$field] = $newFileName;
            }
        }

        $update_data = [
            'student_name' => $request->student_name,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'nationality' => $request->nationality,
            'gender' => $request->gender,
            'place_of_birth' => $request->place_of_birth,
            'dob' => $request->dob,
            'disability_status' => $request->disability_status,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'address' => $request->address,
            'university_email' => $request->university_email,
            'alternative_email' => $request->alternative_email,
            'fixed_phone' => $request->fixed_phone ?: null,
            'gsm_phone' => $request->gsm_phone,
            'cont_person_name' => $request->cont_person_name,
            'relation_to_applicant' => $request->relation_to_applicant,
            'home_phone' => $request->home_phone ?: null,
            'mobile_phone' => $request->mobile_phone,
            'allergies' => $request->allergies ?: null,
            'chronic_diseases' => $request->chronic_diseases ?: null,
            'medications_use' => $request->medications_use ?: null,
            'vaccination_date' => $request->vaccination_date ?: null,
            'visit_date' => $request->visit_date ?: null,
            'spent_operations' => $request->spent_operations ?: null,
            'psychological_support' => $request->psychological_support,
            'hand_preference' => $request->hand_preference,
            'parent_cnic' => $request->parent_cnic,
            'current_semester' => $request->current_semester ?: null,
            'total_credit_hours' => $request->total_credit_hours ?: null,
            'latest_result' => $request->latest_result ?: null,
            'gurdian_phone_number' => $request->gurdian_phone_number ?: null,
            'if_medical_conditions' => $request->if_medical_conditions ?: null,
            'disability_description' => $request->disability_description,
            'has_passport' => $request->has_passport,
            'attestation_description' => $request->attestation_description,
            'program_applying_for' => $request->program_applying_for,
            'previous_educational_qualification' => $request->previous_educational_qualification,
            'last_institution_attended' => $request->last_institution_attended,
            'country_of_last_lnstitution' => $request->country_of_last_lnstitution,
            'native_language' => $request->native_language,
            'other_languages_spoken' => $request->other_languages_spoken,
            'english_proficiency_level' => $request->english_proficiency_level,
            'language_proficiency_test' => $request->language_proficiency_test,
            'language_test_score' => $request->language_proficiency_test === "No" ? null : ($request->language_test_score ?: null),
            'degree_level' => $request->degree_level,
            'desired_faculty' => $request->desired_faculty,
            'preferred_campus' => $request->preferred_campus,
            'declaration' => $request->declaration,
            'declaration_student_name' => $request->declaration_student_name,
            'declaration_student_signature' => $request->declaration_student_signature,
            'declaration_date' => $request->declaration_date,
            'psychological_details' => $request->psychological_details,
            'accommodation_in_pak' => $request->accommodation_in_pak,
            'accommodation_details' => $request->accommodation_details,
        ];

        foreach ($uploadedFiles as $field => $filename) {
            $update_data[$field] = $filename;
        }

        if ($request->has_passport === "Yes") {
            $update_data = array_merge($update_data, [
                'passport_number' => $request->passport_number,
                'pas_isu_date' => $request->pas_isu_date,
                'pas_exp_date' => $request->pas_exp_date,
                'country_of_issuance' => $request->country_of_issuance,
                'province_issuance' => $request->province_issuance,
                'embassy_visa' => $request->embassy_visa,
                'passport_receipt' => null,
            ]);
        } else {
            $update_data['passport_receipt'] = $passportReceiptFilename;
            $update_data['passport_number'] = null;
            $update_data['pas_isu_date'] = null;
            $update_data['pas_exp_date'] = null;
            $update_data['country_of_issuance'] = null;
            $update_data['province_issuance'] = null;
            $update_data['embassy_visa'] = null;
        }

        if ($request->disability_status === "No") {
            $update_data['disability_status'] = "No";
            $update_data['disability_description'] = null;
        }

        if ($request->language_proficiency_test === "No") {
            $update_data['language_test_score'] = null;
            $update_data['language_proficiency_letter'] = null;
        } else {
            $update_data['language_proficiency_letter'] = $uploadedFiles['language_proficiency_letter'] ?? $application->language_proficiency_letter;
        }

        if ($request->psychological_support === "no") {
            $update_data['psychological_support'] = "no";
            $update_data['psychological_details'] = null;
        }

        if ($request->accommodation_in_pak === 'no') {
            $update_data['accommodation_details'] = null;
        }

        $decimalFields = ['language_test_score', 'latest_result', 'total_credit_hours', 'current_semester'];
        foreach ($decimalFields as $field) {
            if (isset($update_data[$field]) && ($update_data[$field] === 'null' || $update_data[$field] === '')) {
                $update_data[$field] = null;
            }
        }

        ApplicationForm::where('id', $application->id)->where('created_by', Auth::user()->id)->update($update_data);

        $studentApplication = StudentApplication::where('student_profile_id', $application->id)
            ->where('created_by', Auth::user()->id)
            ->first();

        if ($studentApplication) {
            $newCourses = is_array($request->course_id) ? array_values($request->course_id) : [];
            $user = Auth::user();

            $studentApplicationData = [
                'university_id' => $request->university_id,
                'department_id' => $request->department_id,
                'program_id' => $request->program_id,
            ];

            if ($user->StudentNo || $user->satellite_student) {
                $studentApplicationData['course_id'] = !empty($newCourses) ? json_encode($newCourses) : null;
            } else {
                $studentApplicationData['course_id'] = null;
            }

            $studentApplication->update($studentApplicationData);
        }

        $approval = ApprovalProcess::where('application_id', $application->id)
            ->where('status', 2)
            ->where('approval_status', 0)
            ->first();

        if ($approval) {
            $approval->update([
                'status' => 1,
                'approval_status' => 2,
                'rejection_remarks' => $request->rejection_remarks,
            ]);

            $fetchreasonfromapprovalprocess = ApprovalProcess::where('created_by', Auth::user()->id)
                ->where('application_id', $application->id)
                ->where('status', 1)
                ->where('approval_status', 2)
                ->pluck('reason')
                ->first();

            approval_log::create([
                'created_by' => Auth::user()->id,
                'application_id' => $application->id,
                'order_number' => $approval->order_number,
                'sender_by' => $approval->sender_by,
                'receivd_by' => $approval->receivd_by,
                'approval_status' => 2,
                'status' => 1,
                'reason' => $fetchreasonfromapprovalprocess,
                'rejection_remarks' => $request->rejection_remarks,
            ]);

            $receivdByUser = User::find($approval->receivd_by);
            $initiator = Auth::user();
            if ($receivdByUser) {
                Mail::to($receivdByUser->email)->send(
                    new ApplicationUpdatedNotification($receivdByUser, $application, $initiator)
                );
            }

            return redirect()->route('managestudentprofile')->with('success', 'Application updated successfully.');
        }

        return redirect()->route('managestudentprofile')->with('success', 'Application updated successfully.');
    }
    /**
     * Send application updated notification email to approver.
     */
    protected function sendApplicationUpdatedNotification($approver, $application, $initiator)
    {
        if ($approver && $approver->email) {
            Mail::to($approver->email)->send(
                new ApplicationUpdatedNotification($approver, $application, $initiator)
            );
        }
    }

    // public function updateApproval(ApplicationForm $applicationForm, Request $request, $id)
    // {
    //     $applicationform = ApplicationForm::find($id);
    //     $user = Auth::user();
    
    //     $authorizedToApprove = ApprovalProcess::where('receivd_by', $user->id)->where('application_id', $applicationform->id)->where('approval_status', 2)->get();
    
    //     if ($authorizedToApprove->isNotEmpty()) {
    //         $data = $request->validate([
    //             'approval_status' => 'required|in:0,1',
    //             'reason' => [
    //             'nullable',
    //                 function ($attribute, $value, $fail) use ($request) {
    //                     if ($request->approval_status == '0' && empty($value)) {
    //                         $fail('Reason is required for rejection.');
    //                     }
    //                 },
    //             ],
    //         ]);
    
    //         $orderNumber = approval::where('user_name', $user->id)->where('order_number', $authorizedToApprove->first()->order_number)
    //         ->value('order_number');
    
    //         if ($orderNumber) {
    //             $authorizedToApprove->each(function ($demandapprovals) use ($data) {
    //                 $demandapprovals->update([
    //                     'approval_status' => $data['approval_status'],
    //                     'reason' => $data['reason'],
    //                     'status' => $data['approval_status'] == 0 ? 2 : 0,
    //                 ]);
    //             });

    //             approval_log::create([
    //                 'created_by' => $user->id,
    //                 'application_id' => $applicationform->id,
    //                 'order_number' => $orderNumber,
    //                 'sender_by' => $authorizedToApprove->first()->sender_by,
    //                 'receivd_by' => $user->id,
    //                 'approval_status' => $data['approval_status'],
    //                 'status' => $data['approval_status'] == 0 ? 2 : 0,
    //                 'reason' => $data['reason'] ?? null,
    //                 'rejection_remarks' => $data['rejection_remarks'] ?? null,
    //             ]);
    
    //             if ($data['approval_status'] == 1) {
    //                 $nextOrderNumber = $orderNumber + 1;
    //                 if ($orderNumber == 1) {
    //                     DB::table('approval_process')
    //                         ->where('application_id', $applicationform->id)
    //                         ->where('order_number', $orderNumber)
    //                         ->update([
    //                             'status' => 4,
    //                             'updated_at' => DB::raw('updated_at')
    //                         ]);
    //                     DB::table('approval_process')
    //                         ->where('application_id', $applicationform->id)
    //                         ->where('order_number', '>', $orderNumber)
    //                         ->update([
    //                             'status' => 0,
    //                             'updated_at' => DB::raw('updated_at')
    //                         ]);
    //                     return redirect()->route('managestudentprofile')->with('success', 'You recommended the application successfully.');
    //                 } else {
    //                     $step1ApprovedCount = ApprovalProcess::where('application_id', $applicationform->id)
    //                         ->where('approval_status', 1)
    //                         ->count();
    
    //                     $step1TotalCount = ApprovalProcess::where('application_id', $applicationform->id)
    //                         ->count();
    
    //                     if ($step1ApprovedCount == $step1TotalCount) {
    //                         DB::table('approval_process')
    //                             ->where('application_id', $applicationform->id)
    //                             ->where('order_number', '<=', $orderNumber)
    //                             ->update(['status' => 3, 'updated_at' => DB::raw('updated_at')]);
    
    //                         return redirect()->route('managestudentprofile')->with('success', 'Request has been fully approved.');
    //                     } else {
    //                         $nextApproval = ApprovalProcess::where('application_id', $applicationform->id)
    //                             ->where('order_number', $nextOrderNumber)
    //                             ->where('approval_status', 2)
    //                             ->first();
    
    //                         if ($nextApproval) {
    //                             $nextApproval->status = 1;
    //                             $nextApproval->save();
    //                             return redirect()->route('managestudentprofile')->with('success', 'Request has been approved.');
    //                         }
    //                     }
    //                 }
    //             } elseif ($data['approval_status'] == 0) {
    //                 $authorizedToApprove->each(function ($demandapprovals) use ($data) {
    //                     $demandapprovals->update([
    //                         'approval_status' => 0,
    //                         'reason' => $data['reason'],
    //                         'status' => 2,
    //                     ]);
    //                 });
    //                 return redirect()->route('managestudentprofile')->with('error', 'Request has been rejected.');
    //             }
    //         } else {
    //             return redirect()->route('managestudentprofile')->with('error', 'You are not authorized to approve this request because of order_number mismatch.');
    //         }
    //     } else {
    //         return redirect()->route('managestudentprofile')->with('error', 'You are not authorized to approve this request.');
    //     }
    
    //     return redirect()->route('managestudentprofile')->with('error', 'Unexpected error occurred. Please try again.');
    // }

    public function updateApproval(ApplicationForm $applicationForm, Request $request, $id)
    {
        $applicationform = ApplicationForm::find($id);
        $user = Auth::user();

        $authorizedToApprove = ApprovalProcess::where('receivd_by', $user->id)
            ->where('application_id', $applicationform->id)
            ->where('approval_status', 2)
            ->get();

        if ($authorizedToApprove->isNotEmpty()) {
            $data = $request->validate([
                'approval_status' => 'required|in:0,1',
                'reason' => [
                    'nullable',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->approval_status == '0' && empty($value)) {
                            $fail('Reason is required for rejection.');
                        }
                    },
                ],
            ]);

            $orderNumber = approval::where('user_name', $user->id)
                ->where('order_number', $authorizedToApprove->first()->order_number)
                ->value('order_number');

            if ($orderNumber) {
                $authorizedToApprove->each(function ($demandapprovals) use ($data) {
                    $demandapprovals->update([
                        'approval_status' => $data['approval_status'],
                        'reason' => $data['reason'],
                        'status' => $data['approval_status'] == 0 ? 2 : 0,
                    ]);
                });

                approval_log::create([
                    'created_by' => $user->id,
                    'application_id' => $applicationform->id,
                    'order_number' => $orderNumber,
                    'sender_by' => $authorizedToApprove->first()->sender_by,
                    'receivd_by' => $user->id,
                    'approval_status' => $data['approval_status'],
                    'status' => $data['approval_status'] == 0 ? 2 : 0,
                    'reason' => $data['reason'] ?? null,
                    'rejection_remarks' => $data['rejection_remarks'] ?? null,
                ]);

                if ($data['approval_status'] == 1) {
                    $nextOrderNumber = $orderNumber + 1;

                    if ($orderNumber == 1) {
                        DB::table('approval_process')
                            ->where('application_id', $applicationform->id)
                            ->where('order_number', $orderNumber)
                            ->update([
                                'status' => 4,
                                'updated_at' => DB::raw('updated_at')
                            ]);

                        DB::table('approval_process')
                            ->where('application_id', $applicationform->id)
                            ->where('order_number', '>', $orderNumber)
                            ->update([
                                'status' => 0,
                                'updated_at' => DB::raw('updated_at')
                            ]);

                        $creator = User::find($applicationform->created_by);
                            if ($creator) {
                                    Mail::to($creator->email)->send(
                                new ApplicationAddedNotification($creator, $applicationform)
                            );
                        }

                        return redirect()->route('managestudentprofile')
                            ->with('success', 'You recommended the application successfully.');
                    } 
                    else {

                        $step1ApprovedCount = ApprovalProcess::where('application_id', $applicationform->id)
                            ->where('approval_status', 1)
                            ->count();

                        $step1TotalCount = ApprovalProcess::where('application_id', $applicationform->id)
                            ->count();

                        if ($step1ApprovedCount == $step1TotalCount) {
                            DB::table('approval_process')
                                ->where('application_id', $applicationform->id)
                                ->where('order_number', '<=', $orderNumber)
                                ->update([
                                    'status' => 3,
                                    'updated_at' => DB::raw('updated_at')
                                ]);

                            $creator = User::find($applicationform->created_by);
                            if ($creator) {
                                Mail::to($creator->email)->send(
                                    new AllApprovalRequestNotification($creator, $applicationform)
                                );
                            }

                            return redirect()->route('managestudentprofile')
                                ->with('success', 'Request has been fully approved.');
                        } 
                        else {
                            $nextApproval = ApprovalProcess::where('application_id', $applicationform->id)
                                ->where('order_number', $nextOrderNumber)
                                ->where('approval_status', 2)
                                ->first();

                            if ($nextApproval) {
                                $nextApproval->status = 1;
                                $nextApproval->save();

                                $nextApprover = User::find($nextApproval->receivd_by);
                                if ($nextApprover) {
                                    Mail::to($nextApprover->email)->send(
                                        new ApprovalRequestNotification($nextApprover, $applicationform)
                                    );
                                }
                                return redirect()->route('managestudentprofile')
                                    ->with('success', 'Request has been approved.');
                            }
                        }
                    }
                } 
                elseif ($data['approval_status'] == 0) {
                    $authorizedToApprove->each(function ($applicationapprovals) use ($data) {
                        $applicationapprovals->update([
                            'approval_status' => 0,
                            'reason' => $data['reason'],
                            'status' => 2,
                        ]);
                    });

                    $creator = User::find($applicationform->created_by);
                    $rejector = User::find($user->id);

                    if ($creator && $rejector) {
                        Mail::to($creator->email)->send(
                            new ApplicationRejectedNotification(
                                $creator,
                                $applicationform,
                                $data['reason'],
                                $rejector
                            )
                        );
                    }
                    return redirect()->route('managestudentprofile')
                        ->with('error', 'Request has been rejected.');
                }
            } else {
                return redirect()->route('managestudentprofile')
                    ->with('error', 'You are not authorized to approve this request because of order_number mismatch.');
            }
        } else {
            return redirect()->route('managestudentprofile')
                ->with('error', 'You are not authorized to approve this request.');
        }

        return redirect()->route('managestudentprofile')
            ->with('error', 'Unexpected error occurred. Please try again.');
    }
    /**
     * Send rejection notification email to the applicant.
     */
    protected function sendApplicationRejectedNotificationCreator($approver, $rejector, $application, $reason = null)
    {
        Mail::to($application->creator->email ?? $application->created_by_email)
            ->send(new ApplicationRejectedNotification($approver, $application, $reason, $rejector));
    }
    /**
     * Send AddApplication notification email to the applicant.
     */
    protected function sendApplicationAddedEmailToCreator($approver, $application)
    {
        Mail::to($approver->email)->send(new ApplicationAddedNotification($approver, $application));
    }
    /**
     * Send AllApprovad notification email to the applicant.
     */
    protected function sendAllApprovadRequestToCreator($creator, $applicationform)
    {
        Mail::to($creator->email)->send(new AllApprovalRequestNotification($creator, $applicationform));
    }

    // public function ExamDepartmentStore(Request $request, $id)
    // {
    //     // echo 'ddd';
    //     // exit;
    //     $request->validate([
    //         'document_label' => 'required|array',
    //         'document_label.*' => 'required|string',
    //         'document_name' => 'array',
    //         'document_name.*' => 'nullable|file|max:5120',
    //         'uploaded_files' => 'array',
    //     ], [
    //         'document_name.*.max' => 'Each file must not exceed 5MB.',
    //         'document_label.*.required' => 'All document labels are required.',
    //     ]);
    //     $applicationForm = ApplicationForm::findOrFail($id);
    //     $user = Auth::user();
    //     $storedLabels = [];
    //     $storedFiles = [];
    //     foreach ($request->document_name as $index => $file) {
    //         if (!$file) {
    //             return back()
    //                 ->withErrors(['document_name.' . $index => 'Please upload all files before update.'])
    //                 ->withInput();
    //         }
    //     }
    //     foreach ($request->document_label as $index => $label) {
    //         $storedLabels[] = $label;
    //         $file = $request->file('document_name')[$index];
    //         $fileName = $file->getClientOriginalName();
    //         $filePath = public_path('examrequiredfiles/' . $fileName);
    //         if (file_exists($filePath)) {
    //             $fileName = pathinfo($fileName, PATHINFO_FILENAME)
    //                 . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    //         }
    
    //         $file->move(public_path('examrequiredfiles'), $fileName);
    //         $storedFiles[] = $fileName;
    //     }
    //     examdepartment::updateOrCreate(
    //         ['applicationform_id' => $applicationForm->id],
    //         [
    //             'document_label' => json_encode($storedLabels),
    //             'document_name' => json_encode($storedFiles),
    //             'created_by_label' => $user->id ?? null,
    //             'student_name' => $user->id ?? null,
    //         ]
    //     );
    
    //     return redirect()->route('managestudentprofile')->with('success', 'Record updated successfully!');
    // }

    public function ExamDepartmentStore(Request $request, $id)
    {
        $request->validate([
            'document_label'   => 'required|array',
            'document_label.*' => 'required|string',
            // 'document_name'    => 'required|file|mimes:pdf,doc,docx|max:5120',
            // 'document_name.*'  => 'required|file|max:5120',
        ], [
            'document_name.*.max'       => 'Each file must not exceed 5MB.',
            'document_label.*.required' => 'All document labels are required.',
        ]);

        $applicationForm = ApplicationForm::findOrFail($id);
        $user = Auth::user();

        foreach ($request->document_label as $index => $label) {
            $fileName = null;

            if ($request->hasFile("document_name.$index")) {
                $file = $request->file("document_name.$index");
                $fileName = $file->getClientOriginalName();
                $filePath = public_path('examrequiredfiles/' . $fileName);

                if (file_exists($filePath)) {
                    $fileName = pathinfo($fileName, PATHINFO_FILENAME)
                        . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                }

                $file->move(public_path('examrequiredfiles'), $fileName);
            }

            examdepartment::updateOrCreate(
                [
                    'applicationform_id' => $applicationForm->id,
                    'document_label'     => $label,
                ],
                [
                    'document_name'    => $fileName,
                    'created_by_label' => $user->id,
                    'student_name'     => $user->id,
                ]
            );
        }
        return redirect()->route('managestudentprofile')->with('success', 'Documents saved successfully!');
    }

    public function storeInterviewDetails(Request $request, $id)
    {
        $validated = $request->validate([
            'interview_date' => 'required|date',
            'interview_time' => 'required',
            'interviewers' => 'required|array',
            'interviewers.*' => 'exists:users,id',
            'interview_outcome' => 'required|string|in:passed,failed,conditional',
            'interview_remarks' => 'nullable|string',
        ]);
    
        $user = Auth::user();
        $applicationForm = ApplicationForm::findOrFail($id);
        $interviewdetails = MeetingCreate::where('student_application_id', $id)->firstOrFail();
    
        $interviewdetails->update([
            'interview_date' => $validated['interview_date'],
            'interview_time' => $validated['interview_time'],
            'interviewers' => json_encode($validated['interviewers']),
            'interview_outcome' => $validated['interview_outcome'],
            'interview_remarks' => $validated['interview_remarks'] ?? null,
            'created_by_label' => $user->id,
            'applicationform_id' => $applicationForm->id,
        ]);
    
        return redirect()->route('managestudentprofile')->with('success', 'Interview details saved successfully.');
    } 
    
}
