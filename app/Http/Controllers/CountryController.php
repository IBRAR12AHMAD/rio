<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
    */
    use TraitFunctions;

    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('managecountry-all', $role_data);
        $check_read_permission = $this->checkPermissions('managecountry-read', $role_data);

        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('managecountry-write', $role_data);
            $edit_permission = $this->checkPermissions('managecountry-edit', $role_data);
            $delete_permission = $this->checkPermissions('managecountry-delete', $role_data);

            if ($request->ajax()) {
                $countries = Country::query();

                return DataTables::of($countries)
                    ->addColumn('status', function ($row) {
                        return $row->status == 1
                            ? '<div class="badge bg-success">Active</div>'
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->addColumn('action', function ($row) use ($edit_permission, $check_all_permission) {
                        $btn = '';
                        if ($edit_permission == 'true' || $check_all_permission == 'true') {
                            $btn = '<a href="' . route('editcountry', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
                                        <i class="bx bx-edit"></i>
                                    </a>';
                        }
                        return $btn;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }

            return view('country.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        return view('country.add');
    }

    /**
     * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        // echo '<pre>';
        // print_r($request->all());
        // exit;
        $request->validate([
            'name' => 'required',
            'shortname' => 'required',
            'status' => 'required'
        ], 
        [
            'name.required' => 'Country Name is required',
            'status.required' => 'Status is required',
            'shortname.required' => 'short name is required'
        ]);
    
        Country::create([
            'name' => $request->name,
            'status' => $request->status,
            'shortname' => $request->shortname,
        ]);
    
        return redirect()->route('managecountry')->with('success', 'Data Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Country $country)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country, $id)
    {
        $country = Country::find($id);
        return view('country.edit',  compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Country $country)
    {
        $update_data = array(
            'name' => $request->name,
            'status' => $request->status,
            'shortname' => $request->shortname,
        );
        Country::whereid($request->id)->update($update_data);
        return redirect()->route('managecountry')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        //
    }
}
