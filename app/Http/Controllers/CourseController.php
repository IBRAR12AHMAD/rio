<?php

namespace App\Http\Controllers;

use App\Models\course;
use App\Models\program;
use App\Models\department;
use App\Models\university;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;
use Yajra\DataTables\Facades\DataTables;

class CourseController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('category-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('category-read', $role_data);
    //     if($check_read_permission == true || $check_all_permission == true){
    //       $write_permission = $this->checkPermissions('category-write', $role_data);
    //       $edit_permission = $this->checkPermissions('category-edit', $role_data);
    //       $delete_permission = $this->checkPermissions('category-delete', $role_data);
    //       $course_data = course::with('programName', 'departmentName')->get();
    //       return view('course.manage', compact('course_data', 'write_permission','edit_permission','delete_permission','check_all_permission'));
    //     }else{
    //         $error = "403";
    //         $heading = "Oops! Forbidden";
    //         $message = "You don't have permission to access this module";
    //         return view('errors.error',compact('message','error','heading'));
    //     }
    // }
    // public function index(Request $request)
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('managecourses-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('managecourses-read', $role_data);
    //     $write_permission = $this->checkPermissions('managecourses-write', $role_data);
    //     $edit_permission = $this->checkPermissions('managecourses-edit', $role_data);
    //     $delete_permission = $this->checkPermissions('managecourses-delete', $role_data);
    
    //     if ($check_read_permission == true || $check_all_permission == true) {
    //         if ($request->ajax()) {
    //             $course_data = course::with('programName', 'departmentName')->select('id', 'course_name', 'program_id', 'department_id', 'status');
    
    //             return DataTables::of($course_data)
    //                 ->addColumn('program', function ($row) {
    //                     return $row->programName->prog_name ?? 'N/A';
    //                 })
    //                 ->addColumn('department', function ($row) {
    //                     return $row->departmentName->department_name ?? 'N/A';
    //                 })
    //                 ->addColumn('status', function ($row) {
    //                     return $row->status == 1 ? '<div class="badge bg-success">Active</div>' : '<div class="badge bg-danger">Inactive</div>';
    //                 })
    //                 ->addColumn('action', function ($row) {
    //                     return '<a class="btn btn-warning mx-1" style="color: #fff;" href="' . route('editcourse', $row->id) . '">
    //                                 <i class="bx bx-edit"></i>
    //                             </a>';
    //                 })
    //                 ->rawColumns(['status', 'action'])
    //                 ->make(true);
    //         }
    
    //         return view('course.manage');
    //     } else {
    //         return view('errors.error', [
    //             'message' => "You don't have permission to access this module",
    //             'error' => "403",
    //             'heading' => "Oops! Forbidden"
    //         ]);
    //     }
    // } 
    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('managecourses-all', $role_data);
        $check_read_permission = $this->checkPermissions('managecourses-read', $role_data);
        $write_permission = $this->checkPermissions('managecourses-write', $role_data);
        $edit_permission = $this->checkPermissions('managecourses-edit', $role_data);
        $delete_permission = $this->checkPermissions('managecourses-delete', $role_data);

        if ($check_read_permission || $check_all_permission) {
            if ($request->ajax()) {
                $course_data = course::with('programName', 'departmentName')
                    ->select('id', 'course_name', 'program_id', 'department_id', 'status');           
                return DataTables::of($course_data)
                    ->addColumn('program', function ($row) {
                        return $row->programName->prog_name ?? 'N/A';
                    })
                    ->addColumn('department', function ($row) {
                        return $row->departmentName->department_name ?? 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return $row->status == 1 
                            ? '<div class="badge bg-success">Active</div>' 
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->filterColumn('program', function ($query, $keyword) {
                        $query->whereHas('programName', function ($q) use ($keyword) {
                            $q->where('prog_name', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('department', function ($query, $keyword) {
                        $query->whereHas('departmentName', function ($q) use ($keyword) {
                            $q->where('department_name', 'like', "%{$keyword}%");
                        });
                    })
                    ->filterColumn('status', function ($query, $keyword) {
                        if (strtolower($keyword) == 'active') {
                            $query->where('status', 1);
                        } elseif (strtolower($keyword) == 'inactive') {
                            $query->where('status', 0);
                        }
                    })
                    ->addColumn('action', function ($row) {
                        return '<a class="btn btn-warning mx-1" style="color: #fff;" href="' . route('editcourse', $row->id) . '">
                                    <i class="bx bx-edit"></i>
                                </a>';
                    })
                    ->rawColumns(['status', 'action'])
                ->make(true);
            }
            return view('course.manage', compact('write_permission','check_read_permission','edit_permission','delete_permission','check_all_permission'));
        } else {
            return view('errors.error', [
                'message' => "You don't have permission to access this module",
                'error' => "403",
                'heading' => "Oops! Forbidden"
            ]);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function loadDepartments(Request $request)
    {
        $departments = department::where('university_id', $request->university_id)->where('status', 1)->get();
        return response()->json($departments);
    }

    public function loadPrograms(Request $request)
    {
        $programs = program::where('dept_id', $request->department_id)->where('status', 1)->get();
        return response()->json($programs);
    }

    public function create()
    {
        $universities = university::where('status', 1)->get();
        return view('course.add', compact('universities'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_name'   => 'required',
            'course_code'   => 'nullable',
            'program_id'    => 'required',
            'department_id' => 'required',
            'university_id' =>  'required',
            'status'        => 'required',
        ], [
            'course_name.required'   => 'The course name is required.',
            'program_id.required'    => 'Please select a program related to the course.',
            'program_id.exists'      => 'The selected program does not exist.',
            'department_id.required' => 'Please select a department related to the course.',
            'department_id.exists'   => 'The selected department does not exist.',
            'university_id.required' => 'Please select a university related to the course.',
            'university_id.exists'   => 'The selected university does not exist.',
            'status.required'        => 'The status field is required.',
        ]);
    
        course::create([
            'course_name'   => $request->course_name,
            'course_code'   => $request->course_code,
            'program_id'    => $request->program_id,
            'department_id' => $request->department_id,
            'university_id' => $request->university_id,
            'status'        => $request->status,
        ]);
        return redirect()->route('managecourse')->with('success', 'Course added successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(course $course)
    {
        //
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function editloadDepartments(Request $request)
    {
        $departments = department::where('university_id', $request->university_id)->where('status', 1)->get();
        return response()->json($departments);
    }

    public function editloadPrograms(Request $request)
    {
        $programs = program::where('dept_id', $request->department_id)->where('status', 1)->get();
        return response()->json($programs);
    }
    
    public function edit(Request $request, $id)
    {
        $course = course::findOrFail($id);
        $universities = university::where('status', 1)->get();
        $departments = department::where('university_id', $course->university_id)->where('status', 1)->get();
        $programs = program::where('dept_id', $course->department_id)->where('status', 1)->get();
    
        return view('course.edit', compact('course', 'universities', 'departments', 'programs'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, course $course)
    {
        $update_data = array(
            'course_name'   => $request->course_name,
            'course_code'   => $request->course_code,
            'program_id'    => $request->program_id,
            'department_id' => $request->department_id,
            'university_id' => $request->university_id,
            'status'        => $request->status,
        );
        course::whereid($request->id)->update($update_data);
        return redirect()->route('managecourse')->with('success', 'course update successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(course $course)
    {
        //
    }
}
