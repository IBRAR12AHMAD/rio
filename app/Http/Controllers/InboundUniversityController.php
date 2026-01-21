<?php

namespace App\Http\Controllers;

use App\Models\inbound_university;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;

class InboundUniversityController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageinbounduniversity-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageinbounduniversity-read', $role_data);
        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('manageinbounduniversity-write', $role_data);
            $edit_permission = $this->checkPermissions('manageinbounduniversity-edit', $role_data);
            $delete_permission = $this->checkPermissions('manageinbounduniversity-delete', $role_data);
            $inbound_university = inbound_university::all();
            return view('inbound_university.manage', compact('inbound_university', 'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        return view('inbound_university.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required',
            'campus' => 'nullable',
        ],
        [
            'name.required' => 'university name is required',
            'status.required' => 'status is required',
        ]);

        inbound_university::create([
            'name' => $request->name,
            'campus' => $request->campus,
            'status' => $request->status,
        ]);
        return redirect()->route('manageinbounduniversity')->with('success', 'Data Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(inbound_university $inbound_university)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, inbound_university $inbound_university)
    {
        $inbound_uni = inbound_university::findOrFail($request->id);
        return view('inbound_university.edit', compact('inbound_uni'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, inbound_university $inbound_university)
    {
        $request->validate([
            'name' => 'required',
        ], [
             'name.required' => 'University name is required',
        ]);

        $update_data = array(
            'name' => $request->name,
            'campus' => $request->campus,
            'status' => $request->status,
        );
        inbound_university::whereid($request->id)->update($update_data);
        return redirect()->route('manageinbounduniversity')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(inbound_university $inbound_university)
    {
        //
    }
}
