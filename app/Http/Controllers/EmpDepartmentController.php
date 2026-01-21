<?php

namespace App\Http\Controllers;

use App\Models\emp_department;
use App\Models\employeeportal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class EmpDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emp_department = emp_department::all();
        return view('emp_department.manage', compact('emp_department'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('emp_department.add');
    }
    /**
     * Store a newly created resource in storage.
     */

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'dep_name'  => 'required',
    //         'latitude'  => 'required',
    //         'longitude' => 'required',
    //         'distance'  => 'required',
    //         'status'    => 'required|in:1,0',
    //     ], [
    //         'dep_name.required' => 'Department Name is required',
    //         'latitude.required' => 'Latitude is required',
    //         'longitude.required' => 'Longitude is required',
    //         'distance.required' => 'Distance is required',
    //         'status.required' => 'Status is required',
    //     ]);

    //     $user = User::find(Auth::id());

    //     if (!$user || !$user->employee_id) {
    //         return redirect()->back()->with('error', 'Your account does not have an associated employee ID.');
    //     }

    //     $employeePortal = employeeportal::where('employee_id', $user->employee_id)->first();

    //     if (!$employeePortal) {
    //         return redirect()->back()->with('error', 'Employee ID does not exist in the Employee Portal records.');
    //     }

    //     emp_department::create([
    //         'dep_name' => $request->dep_name,
    //         'latitude' => $request->latitude,
    //         'longitude' => $request->longitude,
    //         'status' => $request->status,
    //         'distance' => $request->distance,
    //         'created_by' => $employeePortal->employee_id,
    //     ]);

    //     return redirect()->route('emp_department')->with('success', 'Record added successfully.');
    // }

    public function store(Request $request)
    {
        $request->validate([
            'dep_name'  => 'required',
            'latitude'  => 'required',
            'longitude' => 'required',
            'distance'  => 'required',
            'status'    => 'required|in:1,0',
        ], [
            'dep_name.required' => 'Department Name is required',
            'latitude.required' => 'Latitude is required',
            'longitude.required' => 'Longitude is required',
            'distance.required' => 'Distance is required',
            'status.required' => 'Status is required',
        ]);
        
        emp_department::create([
            'dep_name' => $request->dep_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => $request->status,
            'distance' => $request->distance,
            'created_by' => Auth::user()->id,
        ]);
    
        return redirect()->route('emp_department')->with('success', 'Record added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(emp_department $emp_department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(emp_department $emp_department, Request $request)
    {
        $emp_department = emp_department::findOrFail($request->id);
        return view('emp_department.edit', compact('emp_department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, emp_department $emp_department)
    {
        $update_data = array(
            'dep_name' => $request->dep_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => $request->status,
            'distance' => $request->distance,
        );
        emp_department::whereid($request->id)->update($update_data);
        return redirect()->route('emp_department')->with('success', 'Record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(emp_department $emp_department)
    {
        //
    }
}
