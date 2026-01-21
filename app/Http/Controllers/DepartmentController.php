<?php

namespace App\Http\Controllers;

use App\Models\department;
use App\Models\University;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

use function Ramsey\Uuid\v1;

class DepartmentController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('managedepartments-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('managedepartments-read', $role_data);
    //     if($check_read_permission == true || $check_all_permission == true){
    //       $write_permission = $this->checkPermissions('managedepartments-write', $role_data);
    //       $edit_permission = $this->checkPermissions('managedepartments-edit', $role_data);
    //       $delete_permission = $this->checkPermissions('managedepartments-delete', $role_data);
    //       $department = Department::all();
    //       return view('department.manage',compact('department','write_permission','edit_permission','delete_permission','check_all_permission'));
    //     }else{
    //         $error = "403";
    //         $heading = "Oops! Forbidden";
    //         $message = "You don't have permission to access this module";
    //         return view('errors.error',compact('message','error','heading'));
    //     }
    // }
    

    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('managedepartments-all', $role_data);
        $check_read_permission = $this->checkPermissions('managedepartments-read', $role_data);
        $write_permission = $this->checkPermissions('managedepartments-write', $role_data);
        $edit_permission = $this->checkPermissions('managedepartments-edit', $role_data);
        $delete_permission = $this->checkPermissions('managedepartments-delete', $role_data);
        
        if ($check_read_permission == true || $check_all_permission == true) {
            if ($request->ajax()) {
                $departments = Department::query();
                return DataTables::of($departments)
                    ->addColumn('status', function ($row) {
                        return $row->status == 1
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>';
                    })
                    ->addColumn('action', function ($row) use ($check_all_permission) {
                        $edit_url = route('editdepartment', $row->id);
                        $edit_button = $check_all_permission
                            ? '<a href="' . $edit_url . '" class="btn btn-warning mx-1 text-white">
                                <i class="bx bx-edit"></i>
                            </a>'
                            : '';
                        return $edit_button;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            return view('department.manage', compact(
                'write_permission',
                'edit_permission',
                'delete_permission',
                'check_all_permission'
            ));
        } else {
            $error = "403";
            $heading = "Oops! Forbidden";
            $message = "You don't have permission to access this module";
            return view('errors.error', compact('message', 'error', 'heading'));
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $universities = University::get();
        return view('department.add', compact('universities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'department_name' => 'required',
            'status' => 'required',
            'department_code' => 'required',
            'university_id' => 'required',
        ], 
        [
            'department_name.required' => 'Department Name is required',
            'status.required' => 'Status is required',
            'department_code.required' => 'Department Code is required',
            'university_id.required' => 'Please select university in this dropdown'
        ]);
    
        department::create([
            'department_name' => $request->department_name,
            'department_code' => $request->department_code,
            'status' => $request->status,
            'university_id' => $request->university_id,
        ]);
        return redirect()->route('managedepartment')->with('success', 'Data Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(department $department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, department $department)
    {
        $universities = University::all();
        $department = department::find($request->id);
        return view('department.edit',compact('department', 'universities'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, department $department)
    {
        $request->validate([
            'department_name' => 'required',
            'status' => 'required',
            'department_code' => 'required',
            'university_id' => 'required',
        ], 
        [
            'department_name.required' => 'Department Name is required',
            'status.required' => 'Status is required',
            'department_code.required' => 'Department Code is required',
            'university_id.required' => 'Please select university in this dropdown'
        ]);
        
        $update_data = array(
            'department_name' => $request->department_name,
            'department_code' => $request->department_code,
            'status' => $request->status,
            'university_id' => $request->university_id,
        );
        department::whereid($request->id)->update($update_data);
        return redirect()->route('managedepartment')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(department $department)
    {
        //
    }
}