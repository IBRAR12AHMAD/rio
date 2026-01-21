<?php

namespace App\Http\Controllers;

use App\Models\signeduniversities;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Traits\TraitFunctions;

class SigneduniversitiesController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('signeduniversities-all', $role_data);
        $check_read_permission = $this->checkPermissions('signeduniversities-read', $role_data);
        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('signeduniversities-write', $role_data);
            $edit_permission = $this->checkPermissions('signeduniversities-edit', $role_data);
            $delete_permission = $this->checkPermissions('signeduniversities-delete', $role_data);
            $fetchuniversitLogo = signeduniversities::all();
            return view('signeduniversity.manage', compact('fetchuniversitLogo', 'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        return view('signeduniversity.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'university_name' => 'required|string|max:255',
            'university_logo' => 'required|image|max:2048',
            'status' => 'required|in:0,1',
        ],
        [
            'university_name.required' => 'University name is required',
            'university_logo.required' => 'University logo is required',
            'status.required' => 'Status is required',
        ]);
        $user = Auth::user();
        $originalFileName = null;
    
        if ($request->hasFile('university_logo')) {
            $file = $request->file('university_logo');
            $originalFileName = $file->getClientOriginalName();
            $destinationPath = public_path('uploads/signeduniversitieslogo');
            $file->move($destinationPath, $originalFileName);
        }
    
        signeduniversities::create([
            'university_name' => $request->university_name,
            'university_logo' => $originalFileName,
            'status' => $request->status,
            'created_by' => $user->id,
        ]);
    
        return redirect()->route('managesigneduniversity')->with('success', 'Data Added Successfully');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(signeduniversities $signeduniversities)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(signeduniversities $signeduniversities, Request $request)
    {
        $universitylogo = signeduniversities::findOrFail($request->id);
        return view('signeduniversity.edit', compact('universitylogo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:signeduniversities,id',
            'university_name' => 'required|string|max:255',
            'university_logo' => 'nullable|image|max:2048',
            'status' => 'required|in:0,1',
        ]);
    
        $university = signeduniversities::findOrFail($request->id);
        $data = [
            'university_name' => $request->university_name,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ];
        if ($request->hasFile('university_logo')) {
            $file = $request->file('university_logo');
            $originalFileName = $file->getClientOriginalName();
            $destinationPath = public_path('uploads/signeduniversitieslogo');
            $oldFile = $destinationPath . '/' . $university->university_logo;
            if (!empty($university->university_logo) && file_exists($oldFile)) {
                unlink($oldFile);
            }
            $file->move($destinationPath, $originalFileName);
            $data['university_logo'] = $originalFileName;
        }
        $university->update($data);
    
        return redirect()->route('managesigneduniversity')->with('success', 'University updated successfully.');
    }
    
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(signeduniversities $signeduniversities)
    {
        //
    }
}
