<?php

namespace App\Http\Controllers;
use App\Models\course;
use App\Models\User;
use App\Models\program;
use App\Models\department;
use App\Models\university;
use Illuminate\Http\Request;
use App\Models\inboundprogram;
use App\Traits\TraitFunctions;
use App\Models\ApplicationForm;
use App\Models\ApprovalProcess;
use App\Models\inbound_department;
use App\Models\inbound_university;
use App\Models\StudentApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApprovalRequestNotification;



class StudentApplicationController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('studentapplication-all', $role_data);
        $check_read_permission = $this->checkPermissions('studentapplication-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
            $write_permission = $this->checkPermissions('studentapplication-write', $role_data);
            $edit_permission = $this->checkPermissions('studentapplication-edit', $role_data);
            $delete_permission = $this->checkPermissions('studentapplication-delete', $role_data);
            $studentapplication = StudentApplication::where('created_by', Auth::user()->id)->get();
            $applicationForm = ApplicationForm::where('created_by', Auth::id())->latest()->first();
            $hideAddButton = $applicationForm 
                ? StudentApplication::where('student_profile_id', $applicationForm->id)->exists() 
                : false;
            $EdirbuttonDisabled = ApprovalProcess::where('application_id', $applicationForm->id)->where('order_number', 2)->where('approval_status', 1)->first();
            return view('studentapplication.manage', compact('studentapplication','EdirbuttonDisabled','hideAddButton','write_permission','edit_permission','delete_permission','check_all_permission')); 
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
    public function getDepartments(Request $request)
    {
        $user = Auth::user();
        if ($user->StudentNo || $user->satellite_student) {
            $validated = $request->validate([
                'university_id' => 'required|exists:universities,id',
            ]);
            $departments = department::where('university_id', $request->university_id)->where('status', 1) ->get();
        } elseif ($user->ExtStudentNo && !$user->StudentNo && !$user->satellite_student) {
            $validated = $request->validate([
                'university_id' => 'required|exists:inbound_universities,id',
            ]);
            $departments = inbound_department::where('university_id', $request->university_id)->where('status', 1)->get();
        } else {
                return response()->json(['message' => 'Unauthorized access'], 403);
        }
        return response()->json($departments);
    }
    public function getPrograms(Request $request)
    {
        $user = Auth::user();
        if (!$user->ExtStudentNo && !$user->StudentNo && !$user->satellite_student) {
            return response()->json(['message' => 'Unauthorized access'], 403);
        }
        if ($user->StudentNo || $user->satellite_student) {
            $validated = $request->validate([
                'department_id' => 'required|exists:departments,id',
            ]);
            $programs = program::where('dept_id', $request->department_id)
                ->where('status', 1)
                ->get();
        } elseif ($user->ExtStudentNo) {
            $validated = $request->validate([
                'department_id' => 'required|exists:inbound_departments,id',
            ]);
            if ($user->student_category == 2) {
                $programs = inboundprogram::where('department_id', $request->department_id)->where('status', 1)->whereNotIn('id', [98, 99])->get();
            } else {
                $programs = inboundprogram::where('department_id', $request->department_id)->where('status', 1)->get();
            }
        }
        return response()->json($programs);
    }
    public function getCoursesByProgram(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
        ]);
        $user=Auth::user();
        $userType = $request->user_type;
        if ($user->StudentNo || $user->satellite_student) {
            $courses = course::where('program_id', $request->program_id)->where('status', 1)->whereNotNull('campus_id')->get();
        } else if (Auth::user()->ExtStudentNo) {
            $courses = course::where('program_id', $request->program_id)->where('status', 1)->whereNull('campus_id')->get();
        } else {
            return response()->json(['error' => 'Invalid user type'], 400);
        }
        return response()->json($courses);
    }
    public function validateCgpa(Request $request)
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
    public function create()
    {
        $universities = university::where('status', 1)->get();
        $inbounduniversity = inbound_university::where('status', 1)->get();
        return view('studentapplication.add', compact('universities','inbounduniversity'));
    }
    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $user = Auth::user();
    //     if ($user->StudentNo || $user->satellite_student) {
    //         $request->validate([
    //             'university_id' => 'required',
    //             'department_id' => 'required',
    //             'program_id' => 'required',
    //             'course_id' => 'required|array',
    //         ], [
    //             'university_id.required' => 'University Name is required',
    //             'department_id.required' => 'Department Name is required',
    //             'program_id.required' => 'Program Name is required',
    //             'course_id.required' => 'Course Name is required',
    //         ]);
    //     } else {
    //         $request->validate([
    //             'university_id' => 'required',
    //             'department_id' => 'required',
    //             'program_id' => 'required',
    //         ], [
    //             'university_id.required' => 'University Name is required',
    //             'department_id.required' => 'Department Name is required',
    //             'program_id.required' => 'Program Name is required',
    //         ]);
    //     }
    //     $applicationForm = ApplicationForm::where('created_by', Auth::id())->latest()->first();
    
    //     if (!$applicationForm) {
    //         return redirect()->route('managestudentapplication')->with('error', 'Application not found for the logged-in user.');
    //     }
    //     $studentApplication = StudentApplication::create([
    //         'university_id' => $request->university_id,
    //         'department_id' => $request->department_id,
    //         'program_id' => $request->program_id,
    //         'created_by' => Auth::id(),
    //         'student_profile_id' => $applicationForm->id,
    //         'course_id' => json_encode($request->course_id)
    //     ]);
    //     $approvalOrder1 = ApprovalProcess::where('application_id', $applicationForm->id)->where('order_number', 1)->where('status', 4)->first();

    //     if ($approvalOrder1) {
    //         $approvalOrder1->update(['status' => 0]);
    //     }

    //     $approvalOrder2 = ApprovalProcess::where('application_id', $applicationForm->id)->where('order_number', 2)->where('status', 0)->first();

    //     if ($approvalOrder2) {
    //         $approvalOrder2->update(['status' => 1]);
    //     }

    //     return redirect()->route('managestudentapplication')->with('success', 'Your Application has been Submitted and Forwarded for Approval.');
    // }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->StudentNo || $user->satellite_student) {
            $request->validate([
                'university_id' => 'required',
                'department_id' => 'required',
                'program_id' => 'required',
                'course_id' => 'required|array',
            ], [
                'university_id.required' => 'University Name is required',
                'department_id.required' => 'Department Name is required',
                'program_id.required' => 'Program Name is required',
                'course_id.required' => 'Course Name is required',
            ]);
        } else {
            $request->validate([
                'university_id' => 'required',
                'department_id' => 'required',
                'program_id' => 'required',
            ], [
                'university_id.required' => 'University Name is required',
                'department_id.required' => 'Department Name is required',
                'program_id.required' => 'Program Name is required',
            ]);
        }

        $applicationForm = ApplicationForm::where('created_by', Auth::id())->latest()->first();

        if (!$applicationForm) {
            return redirect()->route('managestudentapplication')
                ->with('error', 'Application not found for the logged-in user.');
        }

        $studentApplication = StudentApplication::create([
            'university_id'       => $request->university_id,
            'department_id'       => $request->department_id,
            'program_id'          => $request->program_id,
            'created_by'          => Auth::id(),
            'student_profile_id'  => $applicationForm->id,
            'course_id'          => json_encode($request->course_id),
        ]);

        $approvalOrder1 = ApprovalProcess::where('application_id', $applicationForm->id)
            ->where('order_number', 1)
            ->where('status', 4)
            ->first();

        if ($approvalOrder1) {
            $approvalOrder1->update(['status' => 0]);
        }

        $approvalOrder2 = ApprovalProcess::where('application_id', $applicationForm->id)
            ->where('order_number', 2)
            ->where('status', 0)
            ->first();

        if ($approvalOrder2) {
            $approvalOrder2->update(['status' => 1]);
        }

        $activeApprovers = ApprovalProcess::where('application_id', $applicationForm->id)
            ->where('approval_status', 2)
            ->where('status', 1)
            ->get();

        foreach ($activeApprovers as $approverProcess) {
            $approver = User::find($approverProcess->receivd_by);
            if ($approver) {
                Mail::to($approver->email)->send(
                    new \App\Mail\ApprovalRequestNotification($approver, $applicationForm)
                );
            }
        }

        return redirect()->route('managestudentapplication')
            ->with('success', 'Your Application has been Submitted and Forwarded for Approval.');
    }

    protected function sendApprovalRequestEmail($approver, $application)
    {
        Mail::to($approver->email)->send(new ApprovalRequestNotification($approver, $application));
    }


    /**
     * Display the specified resource.
     */
    public function show(StudentApplication $studentApplication)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function UpdatevalidateCgpa(Request $request)
    {
         $userCgpa = Auth::user()->CGPA;
         $program = program::find($request->id);
         if ($program) {
             if ($userCgpa >= $program->cgpa) {
                 return response()->json(['eligible' => true], 200);
             } else {
                 return response()->json(['eligible' => false, 'message' => 'You are not eligible for this program.'], 200);
             }
         }
     
         return response()->json(['eligible' => false, 'message' => 'Invalid program selected.'], 400);
    } 
    
    public function edit(StudentApplication $studentApplication, Request $request)
    {
        $studentApplication = StudentApplication::findOrFail($request->id);
        $universities = university::where('status', 1)->get();
        $departments = department::where('university_id', $studentApplication->university_id)->where('status', 1)->get();
        $programs = program::where('dept_id', $studentApplication->department_id)->where('status', 1)->get();

        return view('studentapplication.edit', compact('studentApplication', 'universities', 'departments', 'programs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentApplication $studentApplication)
    {
        $update_data = array(
            'university_id' => $request->university_id,
            'department_id' => $request->department_id,
            'program_id' => $request->program_id,
            'created_by' => Auth::id()
           
        );
        StudentApplication::whereid($request->id)->update($update_data);
        return redirect()->route('managestudentapplication')->with('success', 'Record Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentApplication $studentApplication)
    {
        //
    }
}
