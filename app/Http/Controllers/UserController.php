<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use App\Models\department;
use App\Models\program;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpFoundation\Session\Session;

class UserController extends Controller
{
    use TraitFunctions;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('user-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('user-read', $role_data);
    //     if($check_read_permission == true || $check_all_permission == true){
    //       $write_permission = $this->checkPermissions('user-write', $role_data);
    //       $edit_permission = $this->checkPermissions('user-edit', $role_data);
    //       $delete_permission = $this->checkPermissions('user-delete', $role_data);
    //       $users = User::latest()->get();
    //       return view('users.manage',compact('users','write_permission','edit_permission','delete_permission','check_all_permission'));
    //     }else{
    //       $error = "403";
    //       $heading = "Oops! Forbidden";
    //       $message = "You don't have permission to access this module";
    //       return view('errors.error',compact('message','error','heading'));
    //     }

    // }
    // public function index()
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('manageuser-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('manageuser-read', $role_data);

    //     if ($check_read_permission == true || $check_all_permission == true) {
    //         $write_permission = $this->checkPermissions('manageuser-write', $role_data);
    //         $edit_permission = $this->checkPermissions('manageuser-edit', $role_data);
    //         $delete_permission = $this->checkPermissions('manageuser-delete', $role_data);
    //         if (request()->ajax()) {
    //             $users = User::latest()->get();
    //             return DataTables::of($users)
    //                 ->addIndexColumn()
    //                 ->editColumn('status', function ($user) {
    //                     return $user->status === 1 ? '<div class="badge bg-success">Active</div>' : '<div class="badge bg-danger">Inactive</div>';
    //                 })
    //                 ->addColumn('action', function ($user) use ($edit_permission, $check_all_permission) {
    //                     $actions = '';
    //                     if ($edit_permission == 'true' || $check_all_permission == 'true') {
    //                         $actions .= '<a href="' . route('edituser', $user->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
    //                                         <i class="bx bx-edit"></i>
    //                                     </a>';
    //                     }
    //                     return $actions;
    //                 })
    //                 ->rawColumns(['status', 'action'])
    //                 ->make(true);
    //         }
    //         return view('users.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        $check_all_permission = $this->checkPermissions('manageuser-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageuser-read', $role_data);
    
        if ($check_read_permission == true || $check_all_permission == true) {
            if ($request->ajax()) {
                $users = User::select('id', 'name', 'FullName', 'designation', 'ScStext', 'email', 'status');
    
                return DataTables::of($users)
                    ->addColumn('name', function ($user) {
                        return $user->name ?? $user->FullName;
                    })
                    ->addColumn('designation', function ($user) {
                        return $user->designation ?? $user->ScStext;
                    })
                    ->addColumn('status', function ($user) {
                        return $user->status === 1
                            ? '<div class="badge bg-success">Active</div>'
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->addColumn('action', function ($user) {
                        return '<a class="btn btn-warning mx-1" style="color: #fff;" href="' . route('edituser', $user->id) . '">
                                    <i class="bx bx-edit"></i>
                                </a>';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
    
            return view('users.manage');
        } else {
            return view('errors.error', [
                'error' => "403",
                'heading' => "Oops! Forbidden",
                'message' => "You don't have permission to access this module",
            ]);
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {     
        $departments = department::all(); 
        $roles = Role::select('id','name')->wherestatus(1)->get();
        return view('users.add',compact('roles', 'departments'));
      
    }
    public function getProgramsByDepartment(Request $request)
    {
        $programs = program::where('dept_id', $request->department_id)->where('status', 1)->get();
        return response()->json($programs);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {

    //     $data = $request->validate([
    //         'name' => 'required',
    //         'employee_id' => 'required|numeric',
    //         'email' => 'required|email',
    //         'program_id' => 'required',
    //         'dep_id' => 'required',
    //         'password' => [
    //             'required',
    //             'min:8',
    //             'confirmed',
    //             'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/'
    //         ],
    //         'password_confirmation' => 'required|min:8',
    //         'role_id' => 'required|integer|exists:roles,id',
    //         'su_head' => 'required',
    //         'phone_number' => 'required|numeric|regex:/^\+92\d{10}$/',
    //         'status' => 'required|in:0,1',
    //         'gender' => 'required',
    //         'address' => 'required',
    //         ], [
    //             'name.required' => 'Full Name is required',
    //             'employee_id.required' => 'Employee ID is required',
    //             'email.required' => 'Email is required',
    //             'password.regex' => 'Password must include at least one uppercase letter, one number, and one special character (!@#$%^&*).',
    //             'role_id.required' => 'Please select a role',
    //             'role_id.exists' => 'The selected role is invalid',
    //             'su_head.required' => 'SU/FU head must be required',
    //             'phone_number.numeric' => 'Phone Number should be numeric',
    //             'phone_number.regex' => 'Phone Number must start with +92 and be exactly 13 digits long',
    //             'status.required' => 'Status is required',
    //             'Gender.required' => 'Gender is required',
    //             'address.required' => 'Address is required',
    //             'status.required' => 'Status is required',
    //             'status.in' => 'Invalid status selected',
    //             'dep_id.required' => 'department id is required',
    //             'program_id.required' => 'program must be selected',
    //         ]);
        
    //     $employeeIdExists = User::where('employee_id', $request->employee_id)->exists();
        
    //     if ($employeeIdExists) {
    //         return redirect()->route('users.manage')->with('error', 'Invalid Employee ID');
    //     }

    //     $emailExists = User::where('email', $request->email)->exists();
    //     if ($emailExists) {
    //         return redirect()->route('users.manage')->with('error', 'Email already exists.');
    //     }

    //     $user_date = User::create([
    //         'name' => $request->name,
    //         'employee_id' => $request->employee_id,
    //         'designation' => $request->designation,
    //         'profile_user'=> $request->profile_user,
    //         'password' => Hash::make($request->password),
    //         'email' => $request->email,
    //         'program_id' => $request->program_id,
    //         'dep_id' => $request->dep_id,
    //         'status' => $request->status,
    //         'su_head' => $request->su_head,
    //         'role_id' => $request->role_id,
    //         'address' => $request->address,
    //         'phone_number' => $request->phone_number,
    //         'strategic_unit' => $request->strategic_unit,
    //         'functionally_reports_to' => $request->functionally_reports_to,
    //         'functional_head_name' => $request->functional_head_name,
    //         'administratively_reports_to' => $request->administratively_reports_to,
    //         'admin_head_name' => $request->admin_head_name,
    //         'Gender' => $request->Gender,
    //         'address' => $request->address,
    //         'created_by' => Auth::user()->id,
    //     ]);     
    //     $model_array = array(
    //         'model_type' => 'App\Models\User',
    //         'role_id'   => $request->input('role_id'),
    //         'model_id'   => $user_date->id,

    //     );
    //     DB::table('model_has_roles')->insert($model_array);

    //     return redirect()->route('users.manage')->with('success','user Added Successfully');
    // }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'employee_id' => 'required|numeric',
            'email' => 'required|email',
            'program_id' => 'required',
            'dep_id' => 'required',
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/'
            ],
            'password_confirmation' => 'required|min:8',
            'role_id' => 'required|integer|exists:roles,id',
            'su_head' => 'required',
            'phone_number' => 'required|numeric|regex:/^\+92\d{10}$/',
            'status' => 'required|in:0,1',
            'Gender' => 'required',
            'address' => 'required',
            ], [
                'name.required' => 'Full Name is required',
                'employee_id.required' => 'Employee ID is required',
                'email.required' => 'Email is required',
                'password.regex' => 'Password must include at least one uppercase letter, one number, and one special character (!@#$%^&*).',
                'role_id.required' => 'Please select a role',
                'role_id.exists' => 'The selected role is invalid',
                'su_head.required' => 'SU/FU head must be required',
                'phone_number.numeric' => 'Phone Number should be numeric',
                'phone_number.regex' => 'Phone Number must start with +92 and be exactly 13 digits long',
                'status.required' => 'Status is required',
                'Gender.required' => 'Gender is required',
                'address.required' => 'Address is required',
                'status.required' => 'Status is required',
                'status.in' => 'Invalid status selected',
                'dep_id.required' => 'department id is required',
                'program_id.required' => 'program must be selected',
            ]);
        $employeeIdExists = User::where('employee_id', $request->employee_id)->exists();
        
        if ($employeeIdExists) {
            return redirect()->route('users.manage')->with('error', 'Invalid Employee ID');
        }

        $emailExists = User::where('email', $request->email)->exists();
        if ($emailExists) {
            return redirect()->route('users.manage')->with('error', 'Email already exists.');
        }

        $user_date = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'su_head' => $request->su_head,
            'designation' => $request->designation,
            'employee_id' => $request->employee_id,
            'profile_user' => $request->profile_user,
            'dep_id' => $request->dep_id,
            'program_id' => $request->program_id,
            'status' => $request->status,
            'address' => $request->address,
            'role_id' => $request->role_id,
            'Gender' => $request->Gender,
            'phone_number' => $request->phone_number,
            'functionally_reports_to' => $request->functionally_reports_to,
            'functional_head_name' => $request->functional_head_name,
            'administratively_reports_to' => $request->administratively_reports_to,
            'admin_head_name' => $request->admin_head_name,
            'strategic_unit' => $request->strategic_unit,
            'created_by' => Auth::user()->id,
        ]);   
        $model_array = array(
            'model_type' => 'App\Models\User',
            'role_id'   => $request->input('role_id'),
            'model_id'   => $user_date->id,

        );
        DB::table('model_has_roles')->insert($model_array);

        return redirect()->route('users.manage')->with('success','User Added Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getProgramsByDepartmentOnEdit(Request $request)
    {
        $programs = program::where('dept_id', $request->department_id)->where('status', 1)->get();
        return response()->json($programs);
    }
    public function edit($id)
    {
        $user = User::find($id);
        $departments = department::all();
        $programs = $user->dep_id ? program::where('dept_id', $user->dep_id)->get() : [];
        // $userRole = $user->roles->toArray();
        $result = DB::table('model_has_roles')->select('role_id')->where('model_id', '=' ,$id )->get();
        $userRole = '';
        if(!$result->isEmpty()){
            $userRole = $result[0]->role_id;
        }
        
        $roles = Role::select('id','name')->wherestatus(1)->get();
        return view('users.edit',compact('user','userRole','roles', 'departments','programs'));
    }

    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'email' => 'required|email',
            'dep_id' => 'required|exists:departments,id',
            'program_id' => 'required|exists:programs,id',
            'phone_number' => [
                'required',
                'regex:/^\+92\d{10}$/',
            ],
        ];
        if ($request->filled('password')) {
            $rules['password'] = [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/'
            ];
            $rules['password_confirmation'] = 'required|min:8';
        }
        $messages = [
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'password.regex' => 'Password must include at least one uppercase letter, one number, and one special character (!@#$%^&*).',
            'phone_number.required' => 'Phone number is required',
        ];
    
        $data = $request->validate($rules, $messages);

        $employeeIdExists = User::where('employee_id', $request->employee_id)->exists();

        if (!$employeeIdExists) {
            return redirect()->route('users.manage')->with('error', 'Invalid Employee ID');
        }
        $profile_user = $request->has('profile_user') ? 1 : 0;
        $update_data = array(
            'name' => $request->name,
            'email' => $request->email,
            'su_head' => $request->su_head,
            'employee_id' => $request->employee_id,
            'profile_user' => $profile_user,
            'dep_id' => $request->dep_id,
            'program_id' => $request->program_id,
            'status' => $request->status,
            'address' => $request->address,
            'role_id' => $request->role_id,
            'Gender' => $request->Gender,
            'phone_number' => $request->phone_number,
            'designation' => $request->designation,
            'functionally_reports_to' => $request->functionally_reports_to,
            'functional_head_name' => $request->functional_head_name,
            'administratively_reports_to' => $request->administratively_reports_to,
            'admin_head_name' => $request->admin_head_name,
            'strategic_unit' => $request->strategic_unit,
        );

        if ($request->filled('password')) {
            $update_data['password'] = Hash::make($request->password);
        }
        
         User::whereid($request->id)->update($update_data);
        $user = User::find($request->id);
   
        $role = DB::table('model_has_roles')->where('model_id', $user->id)->first();
        
       if($role){
        DB::table('model_has_roles')->where('model_id', $user->id)->update(['role_id' => $request->role_id]);
       }else{
            $model_array = array(
                'model_type' => 'App\Models\User',
                'role_id'   => $request->input('role_id'),
                'model_id'   => $user->id,

            );
            DB::table('model_has_roles')->insert($model_array);
       }
        
        return redirect()->route('users.manage')->with('success','Record updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy()
    {
        $id = $_REQUEST['id'];
        User::whereid($id)->delete();
        return redirect()->route('users.manage')->with('error','Data Deleted Successfully');
    }

    /**
     *
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function changeStatus()
    // {
    //     $id = $_REQUEST['id'];
    //     $status = $_REQUEST['status'];
    //     $update_data = array(
    //         'status' => $status,
    //     );
    //     User::whereid($id)->update($update_data);
    //     return redirect()->route('manageuser');
    // }

    public function profile() {
        return view('users.profile');
    }
    public function updateProfile(Request $request)
    {
        $request->validate([
            'profile_img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $user = Auth::user();
    
        if ($request->hasFile('profile_img')) {
            $destinationPath = 'userprofile';
            $originalName = $request->profile_img->getClientOriginalName();
            $filePath = public_path($destinationPath . '/' . $originalName);
    
            // Check for existing file and rename if necessary
            if (file_exists($filePath)) {
                $filename = pathinfo($originalName, PATHINFO_FILENAME);
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                $originalName = $filename . '_' . time() . '.' . $extension;
            }
    
            $request->profile_img->move(public_path($destinationPath), $originalName);
    
            // Store only the file name in the database
            $user->profile_img = $originalName;
            $user->save();
    
            return redirect()->back()->with('success', 'Profile updated successfully.');
        }
    
        return redirect()->back()->with('error', 'Please select a valid image.');
    }

}