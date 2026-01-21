<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use TraitFunctions;

    // public function index(Request $request)
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('managecity-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('managecity-read', $role_data);
    
    //     if ($check_read_permission == true || $check_all_permission == true) {
    //         $write_permission = $this->checkPermissions('managecity-write', $role_data);
    //         $edit_permission = $this->checkPermissions('managecity-edit', $role_data);
    //         $delete_permission = $this->checkPermissions('managecity-delete', $role_data);
    
    //         if ($request->ajax()) {
    //             ini_set('memory_limit', '256M');
    //             $cities = City::with('stateName')->get();
    //             return datatables()
    //                 ->of($cities)
    //                 ->addColumn('state_name', function ($row) {
    //                     return $row->stateName->name ?? 'N/A';
    //                 })
    //                 ->addColumn('status', function ($row) {
    //                     return $row->status == 1
    //                         ? '<div class="badge bg-success">Active</div>'
    //                         : '<div class="badge bg-danger">Inactive</div>';
    //                 })
    //                 ->addColumn('action', function ($row) use ($edit_permission, $check_all_permission) {
    //                     $btn = '';
    //                     if ($edit_permission == 'true' || $check_all_permission == 'true') {
    //                         $btn = '<a href="' . route('editcity', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
    //                                     <i class="bx bx-edit"></i>
    //                                 </a>';
    //                     }
    //                     return $btn;
    //                 })
    //                 ->rawColumns(['status', 'action'])
    //                 ->make(true);
    //         }
    
    //         return view('city.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        $check_all_permission = $this->checkPermissions('managecity-all', $role_data);
        $check_read_permission = $this->checkPermissions('managecity-read', $role_data);

        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission = $this->checkPermissions('managecity-write', $role_data);
            $edit_permission = $this->checkPermissions('managecity-edit', $role_data);
            $delete_permission = $this->checkPermissions('managecity-delete', $role_data);

            if ($request->ajax()) {
                ini_set('memory_limit', '256M');

                $query = City::with('stateName')->select(['id', 'city_name', 'state_id', 'status']);

                return datatables()
                    ->eloquent($query)
                    ->addColumn('state_name', function ($row) {
                        return $row->stateName->name ?? 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return $row->status == 1
                            ? '<div class="badge bg-success">Active</div>'
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->addColumn('action', function ($row) use ($edit_permission, $check_all_permission) {
                        $btn = '';
                        if ($edit_permission == 'true' || $check_all_permission == 'true') {
                            $btn = '<a href="' . route('editcity', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
                                        <i class="bx bx-edit"></i>
                                    </a>';
                        }
                        return $btn;
                    })
                    ->filterColumn('id', function ($query, $keyword) {
                        $query->whereRaw("id like ?", ["%{$keyword}%"]);
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }

            return view('city.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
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
        $state = State::all();
        return view('city.add', compact('country', 'state'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'city_name' => 'required',
            'state_id' => 'required',
            'status' => 'required'
        ], 
        [
            'city_name.required' => 'City Name is required',
            'state_id.required' => 'State Name is required',
            'status.required' => 'Status is required'
        ]);
    
        City::create([
            'city_name' => $request->city_name,
            'state_id' => $request->state_id,
            'status' => $request->status,
        ]);
    
        return redirect()->route('managecity')->with('success', 'Data Added Successfully');
    }
    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city, $id)
    {
        $city = City::find($id);
        $country = Country::all();
        $state = State::all();
        return view('city.edit', compact('city', 'country', 'state'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city)
    {
        $request->validate([
            'city_name' => 'required',
        ], 
        [
            'city_name.required' => 'City Name is required',
        ]);

        $update_data = array(
            'city_name' => $request->city_name,
            'state_id' => $request->state_id,
            'status' => $request->status,
        );
        City::whereid($request->id)->update($update_data);
        return redirect()->route('managecity')->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        //
    }
}
