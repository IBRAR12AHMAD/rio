<?php

namespace App\Http\Controllers;

use App\Models\inbound_department;
use App\Models\inbound_university;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;

class InboundDepartmentController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageinbounddepartment-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageinbounddepartment-read', $role_data);
        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('manageinbounddepartment-write', $role_data);
            $edit_permission = $this->checkPermissions('manageinbounddepartment-edit', $role_data);
            $delete_permission = $this->checkPermissions('manageinbounddepartment-delete', $role_data);
            $fetchinboundDepartment=inbound_department::with('InboundDepName')->get();
            return view('inbounddepartment.manage', compact('fetchinboundDepartment', 'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        $fetchuniversity=inbound_university::where('status', 1)->get();
        return view('inbounddepartment.add', compact('fetchuniversity'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'department_code' => 'required',
            'status' => 'required',
            'university_id' => 'required',
        ],
        [
            'name.required' => 'department name is required',
            'department_code.required' => 'depatment code is required',
            'university_id.required' => 'university name is required',
            'status.required' => 'status is required',
        ]);
        inbound_department::create([
            'name' => $request->name,
            'department_code' => $request->department_code,
            'university_id' => $request->university_id,
            'status' => $request->status,
        ]);
        return redirect()->route('manageinbounddepartment')->with('success', 'Data Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(inbound_department $inbound_department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, inbound_department $inbound_department)
    {
        $inbound_dept=inbound_department::findOrFail($request->id);
        $fetchInboundUniversity=inbound_university::where('status', 1)->get();
        return view('inbounddepartment.edit', compact('inbound_dept','fetchInboundUniversity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, inbound_department $inbound_department)
    {
        $request->validate([
            'name' => 'required',
        ], [
             'name.required' => 'department name is required',
        ]);

        $update_data = array(
            'name' => $request->name,
            'department_code' => $request->department_code,
            'university_id' => $request->university_id,
            'status' => $request->status,
        );
        inbound_department::whereid($request->id)->update($update_data);
        return redirect()->route('manageinbounddepartment')->with('success','Data Updated Successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(inbound_department $inbound_department)
    {
        //
    }
}
