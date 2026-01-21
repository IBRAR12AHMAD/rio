<?php

namespace App\Http\Controllers;

use App\Models\program;
use App\Models\Universiy;
use App\Models\University;
use Illuminate\Http\Request;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Models\department;

class ProgramController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageprograms-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageprograms-read', $role_data);
        $write_permission = $this->checkPermissions('manageprograms-write', $role_data);
        $edit_permission = $this->checkPermissions('manageprograms-edit', $role_data);
        $delete_permission = $this->checkPermissions('manageprograms-delete', $role_data);
      
        if ($check_read_permission || $check_all_permission) {
            if ($request->ajax()) {
                $programs = program::with('department', 'university')->select('programs.*');
                return DataTables::of($programs)
                    ->addColumn('department', function ($program) {
                        return $program->department->department_name ?? 'N/A';
                    })
                    ->addColumn('university', function ($program) {
                        return $program->university->university_name ?? 'N/A';
                    })
                    ->addColumn('status', function ($program) {
                        return $program->status == 1
                            ? '<div class="badge bg-success">Active</div>'
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->addColumn('action', function ($program) use ($check_all_permission) {
                        $editUrl = route('editprogram', $program->id);
    
                        return $check_all_permission
                            ? "<a href='{$editUrl}' class='btn btn-warning mx-1' style='color: #fff;'><i class='bx bx-edit'></i></a>"
                            : '';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            return view('programs.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
    public function create(Request $request)
    {
        $universities = University::where('status', 1)->get();
        $department = department::where('status', 1)->get();
        return view('programs.add', compact('department', 'universities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // echo '<pre>';
        // print_r($request->all());
        // die;
        $request->validate([
            'prog_name' => 'required',
            'dept_id' => 'required',
            'prog_code' => 'required',
            'define_eligibility_criteria' => 'required',
            'status' => 'required',
            'cgpa' => 'required',
            'university_id' => 'required',
        ], 
        [
            'prog_name.required' => 'Program Name is required',
            'status.required' => 'Status is required',
            'dept_id.required' => 'Department Name is required',
            'prog_code.required' => 'Program Code is required',
            'cgpa.required' => 'CGPA is required',
            'university_id.required' => 'University name is required',
            'define_eligibility_criteria.required' => 'define eligibility criteria for this program',
        ]);
    
        program::create([
            'prog_name' => $request->prog_name,
            'dept_id' => $request->dept_id,
            'prog_code' => $request->prog_code,
            'status' => $request->status,
            'university_id' => $request->university_id,
            'cgpa' => $request->cgpa,
            'define_eligibility_criteria' => $request->define_eligibility_criteria,
        ]);
        return redirect()->route('manageprogram')->with('success', 'Program Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(program $program)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(program $program, $id)
    {
        $universities = University::where('status', 1)->get();
        $program = program::findOrFail($id);
        $department = department::where('status', 1)->get();
        return view('programs.edit', compact('department', 'program', 'universities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, program $program)
    {

        $request->validate([
            'prog_name' => 'required|string|max:255',
            'dept_id' => 'required|exists:departments,id',
            'prog_code' => 'required|string|max:50',
            'status' => 'required|in:1,0',
            'cgpa' => 'required',
            'university_id' => 'required',
            'define_eligibility_criteria' => 'required',
        ]);
        $program = program::findOrFail($request->id);
        
        $program->update([
            'prog_name' => $request->prog_name,
            'dept_id' => $request->dept_id,
            'prog_code' => $request->prog_code,
            'status' => $request->status,
            'cgpa' => $request->cgpa,
            'university_id' => $request->university_id,
            'define_eligibility_criteria' => $request->define_eligibility_criteria,
        ]);
        return redirect()->route('manageprogram')->with('success', 'Program updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(program $program)
    {
        //
    }
}
