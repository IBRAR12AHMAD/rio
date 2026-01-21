<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\department;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
    */
    // public function index(Request $request)
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('managefaculty-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('managefaculty-read', $role_data);
    //     $write_permission = $this->checkPermissions('managefaculty-write', $role_data);
    //     $edit_permission = $this->checkPermissions('managefaculty-edit', $role_data);
    //     $delete_permission = $this->checkPermissions('managefaculty-delete', $role_data);
        
    //     if ($check_read_permission == true || $check_all_permission == true) {
    //         if ($request->ajax()) {
    //             $faculty = Faculty::with('department');
            
    //             return DataTables::of($faculty)
    //                 ->addColumn('department', function ($row) {
    //                     return $row->department ? $row->department->department_name : 'N/A';
    //                 })
    //                 ->addColumn('status', function ($row) {
    //                     return $row->status == 1
    //                         ? '<span class="badge bg-success">Active</span>'
    //                         : '<span class="badge bg-danger">Inactive</span>';
    //                 })
    //                 ->addColumn('action', function ($row) use ($check_all_permission) {
    //                     $edit_url = route('editfaculty', $row->id);
    //                     $edit_button = $check_all_permission
    //                         ? '<a href="' . $edit_url . '" class="btn btn-warning mx-1 text-white">
    //                             <i class="bx bx-edit"></i>
    //                         </a>'
    //                         : '';
    //                     return $edit_button;
    //                 })
    //                 ->rawColumns(['status', 'action'])
    //                 ->make(true);
    //         }
            
    //         return view('faculty.manage', compact('write_permission','edit_permission','delete_permission','check_all_permission'
    //         ));
    //     } else {
    //         $error = "403";
    //         $heading = "Oops! Forbidden";
    //         $message = "You don't have permission to access this module";
    //         return view('errors.error', compact('message', 'error', 'heading'));
    //     }
    // }
    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('managefaculty-all', $role_data);
        $check_read_permission = $this->checkPermissions('managefaculty-read', $role_data);
        $write_permission = $this->checkPermissions('managefaculty-write', $role_data);
        $edit_permission = $this->checkPermissions('managefaculty-edit', $role_data);
        $delete_permission = $this->checkPermissions('managefaculty-delete', $role_data);
        
        if ($check_read_permission || $check_all_permission) {
            if ($request->ajax()) {
                $faculty = Faculty::with('department')->select('faculties.*');
    
                return DataTables::of($faculty)
                    ->filter(function ($query) use ($request) {
                        if ($request->has('search') && $request->search['value'] !== '') {
                            $searchValue = $request->search['value'];
    
                            if (is_numeric($searchValue)) {
                                $query->where('id', $searchValue);
                            } else {
                                $query->where(function ($q) use ($searchValue) {
                                    $q->where('faculty_name', 'like', "%{$searchValue}%")
                                      ->orWhereHas('department', function ($subQuery) use ($searchValue) {
                                          $subQuery->where('department_name', 'like', "%{$searchValue}%");
                                      });
                                });
                            }
                        }
                    })
                    ->addColumn('department', function ($row) {
                        return $row->department ? $row->department->department_name : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return $row->status == 1
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>';
                    })
                    ->addColumn('action', function ($row) use ($check_all_permission) {
                        $edit_url = route('editfaculty', $row->id);
                        return $check_all_permission
                            ? '<a href="' . $edit_url . '" class="btn btn-warning mx-1 text-white">
                                <i class="bx bx-edit"></i>
                            </a>'
                            : '';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            return view('faculty.manage', compact('write_permission','edit_permission','delete_permission','check_all_permission'));
        } else {
            return view('errors.error', [
                'error' => "403",
                'heading' => "Oops! Forbidden",
                'message' => "You don't have permission to access this module"
            ]);
        }
    }    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $department = department::all();
        return view('faculty.add', compact('department')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'faculty_name' => 'required',
            'dept_id' => 'required',
            'status' => 'required',
        ], 
        [
            'faculty_name.required' => 'Faculty Name is required',
            'status.required' => 'Status is required',
            'dept_id.required' => 'Department id is required'
        ]);
    
        Faculty::create([
            'faculty_name' => $request->faculty_name,
            'dept_id' => $request->dept_id,
            'status' => $request->status,
        ]);
        return redirect()->route('managefaculty')->with('success', 'Faculty Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Faculty $faculty)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Faculty $faculty, $id)
    {
        $faculty = Faculty::findOrFail($id);
        $department = department::all();
        return view('faculty.edit', compact('department', 'faculty'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faculty $faculty)
    {
        $request->validate([
            'faculty_name' => 'required',
        ], 
        [
            'faculty_name.required' => 'Faculty Name is required',
        ]);

        $update_data = array(
            'faculty_name' => $request->faculty_name,
            'dept_id' => $request->dept_id,
            'status' => $request->status,
        );
        Faculty::whereid($request->id)->update($update_data);
        return redirect()->route('managefaculty')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faculty $faculty)
    {
        //
    }
}
