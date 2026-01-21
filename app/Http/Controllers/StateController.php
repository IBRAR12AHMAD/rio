<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use TraitFunctions;

    public function index()
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('managestate-all', $role_data);
        $check_read_permission = $this->checkPermissions('managestate-read', $role_data);
    
        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('managestate-write', $role_data);
            $edit_permission = $this->checkPermissions('managestate-edit', $role_data);
            $delete_permission = $this->checkPermissions('managestate-delete', $role_data);
    
            $states = State::query();
            if (request()->ajax()) {
                return DataTables::of($states)
                    ->addColumn('country_name', function ($state) {
                        return $state->country->name;
                    })
                    ->addColumn('status', function ($state) {
                        return $state->status == 1
                            ? '<div class="badge bg-success">Active</div>'
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->addColumn('action', function ($state) use ($edit_permission, $check_all_permission) {
                        $editButton = '';
    
                        if ($edit_permission == 'true' || $check_all_permission == 'true') {
                            $editButton = '<a href="' . route('editstate', $state->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
                                <i class="bx bx-edit"></i>
                            </a>';
                        }
                        return $editButton;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
    
            return view('state.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        $country = Country::all();
        return view('state.add', compact('country')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'country_id' => 'required',
            'status' => 'required'
        ], 
        [
            'name.required' => 'State Name is required',
            'country_id.required' => 'Country is required',
            'status.required' => 'Status is required'
        ]);
    
        State::create([
            'name' => $request->name,
            'country_id' => $request->country_id,
            'status' => $request->status,
        ]);
    
        return redirect()->route('managestate')->with('success', 'Data Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(State $state)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(State $state, $id)
    {
        $country = Country::all();
        $state = State::find($id);
        return view('state.edit', compact('country', 'state')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, State $state)
    {
        $request->validate([
            'name' => 'required',
        ], 
        [
            'name.required' => 'State Name is required',
        ]);

        $update_data = array(
            'name' => $request->name,
            'country_id' => $request->country_id,
            'status' => $request->status,
        );
        State::whereid($request->id)->update($update_data);
        return redirect()->route('managestate')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(State $state)
    {
        //
    }
}
