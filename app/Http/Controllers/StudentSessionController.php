<?php
namespace App\Http\Controllers;

use App\Models\StudentSession;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;

class StudentSessionController extends Controller
{
    /**
     * Display a listing of the resource.
    */
    use TraitFunctions;

    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('studentsession-all', $role_data);
        $check_read_permission = $this->checkPermissions('studentsession-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
            $write_permission = $this->checkPermissions('studentsession-write', $role_data);
            $edit_permission = $this->checkPermissions('studentsession-edit', $role_data);
            $delete_permission = $this->checkPermissions('studentsession-delete', $role_data);
            $studentSession = studentSession::get();
            return view('studentsession.manage', compact('studentSession','write_permission','edit_permission','delete_permission','check_all_permission')); 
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
        return view('studentsession.add'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_badge' => 'required',
            'status' => 'required'
        ], 
        [
            'student_badge.required' => 'Student Badge is required',
            'status.required' => 'Status is required'
        ]);
    
        StudentSession::create([
            'student_badge' => $request->student_badge,
            'status' => $request->status,
            'created_by' => Auth::user()->id,
        ]);
    
        return redirect()->route('managestudentsession')->with('success', 'Data Added Successfully');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(StudentSession $studentSession)
    {
      //    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentSession $studentSession, $id)
    {
        $studentSession = StudentSession::find($id);
        return view('studentsession.edit',  compact('studentSession'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentSession $studentSession)
    {
        $request->validate([
            'student_badge' => 'required',
        ],
        [
            'student_badge.required' => 'Student Badge is required',
        ]);

        $update_data = array(
            'student_badge' => $request->student_badge,
            'status' => $request->status,
        );
        StudentSession::whereid($request->id)->update($update_data);
        return redirect()->route('managestudentsession')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentSession $studentSession)
    {
        //
    }
}
