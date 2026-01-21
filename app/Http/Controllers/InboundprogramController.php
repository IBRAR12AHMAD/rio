<?php

namespace App\Http\Controllers;

use App\Models\inboundprogram;
use App\Models\inbound_university;
use App\Models\inbound_department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;

class InboundprogramController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageinboundprogram-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageinboundprogram-read', $role_data);
        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('manageinboundprogram-write', $role_data);
            $edit_permission = $this->checkPermissions('manageinboundprogram-edit', $role_data);
            $delete_permission = $this->checkPermissions('manageinboundprogram-delete', $role_data);
            $inboundprogram=inboundprogram::all();
            return view('inboundprogram.manage', compact('inboundprogram', 'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        $inboundUniversity=inbound_university::where('status', 1)->get();
        $department=inbound_department::where('status', 1)->get();
        return view('inboundprogram.add', compact('inboundUniversity', 'department'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'program_code' => 'required',
            'university_id' => 'required',
            'department_id' => 'required',
            'program_criteria' => 'required',
            'define_eligibility_criteria' => 'nullable',
            'status' => 'required',
        ],
        [
            'name.required' => 'program name is required',
            'program_code.required' => 'program code is required',
            'university_id.required' => 'university is required',
            'department_id.required' => 'department is required',
            'program_criteria.required' => 'program criteria is required',
            'status.required' => 'status is required',
        ]);

        inboundprogram::create([
            'name' => $request->name,
            'program_code' => $request->program_code,
            'university_id' => $request->university_id,
            'department_id' => $request->department_id,
            'program_criteria' => $request->program_criteria,
            'status' => $request->status,
            'define_eligibility_criteria' => $request->define_eligibility_criteria,
        ]);

        return redirect()->route('manageinboundprogram')->with('success', 'Data Inserted Successfuly.');
    }

    /**
     * Display the specified resource.
     */
    public function show(inboundprogram $inboundprogram)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, inboundprogram $inboundprogram)
    {
        $program = InboundProgram::findOrFail($request->id);
        $university=inbound_university::where('status', 1)->get();
        $department=inbound_department::where('status', 1)->get();
        return view('inboundprogram.edit', compact('program', 'university', 'department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, inboundprogram $inboundprogram)
    {
        {
            $request->validate([
                'name' => 'required',
                'program_code' => 'required',
                'university_id' => 'required',
                'department_id' => 'required',
                'program_criteria' => 'required',
                'define_eligibility_criteria' => 'nullable',
                'status' => 'required',
            ], [
                'name.required' => 'program name is required',
                'program_code.required' => 'program code is required',
                'university_id.required' => 'university is required',
                'department_id.required' => 'department is required',
                'program_criteria.required' => 'program criteria is required',
                'status.required' => 'status is required',
            ]);
    
            $update_data = array(
                'name' => $request->name,
                'program_code' => $request->program_code,
                'university_id' => $request->university_id,
                'department_id' => $request->department_id,
                'program_criteria' => $request->program_criteria,
                'define_eligibility_criteria' => $request->define_eligibility_criteria,
                'status' => $request->status,
            );
            inboundprogram::whereid($request->id)->update($update_data);
            return redirect()->route('manageinboundprogram')->with('success','Data Updated Successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(inboundprogram $inboundprogram)
    {
        //
    }
}
