<?php

namespace App\Http\Controllers;

use App\Models\university;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Traits\TraitFunctions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class UniversityController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $role_data = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission = $this->checkPermissions('manageuniversity-all', $role_data);
    //     $check_read_permission = $this->checkPermissions('manageuniversity-read', $role_data);
    
    //     if ($check_read_permission == true || $check_all_permission == true) {
    //         $write_permission = $this->checkPermissions('manageuniversity-write', $role_data);
    //         $edit_permission = $this->checkPermissions('manageuniversity-edit', $role_data);
    //         $delete_permission = $this->checkPermissions('manageuniversity-delete', $role_data);
    //         if (request()->ajax()) {
    //             $universities = University::with('countryDetail', 'stateDetail', 'cityDetail')
    //                 ->select('id', 'university_name', 'country', 'state', 'city', 'status')
    //                 ->get();
    
    //             return DataTables::of($universities)
    //                 ->addColumn('status', function($row){
    //                     return $row->status == 1 ? '<div class="badge bg-success">Active</div>' : '<div class="badge bg-danger">Inactive</div>';
    //                 })
    //                 ->addColumn('country', function($row){
    //                     return $row->countryDetail ? $row->countryDetail->name : 'N/A';
    //                 })
    //                 ->addColumn('state', function($row){
    //                     return $row->stateDetail ? $row->stateDetail->name : 'N/A';
    //                 })
    //                 ->addColumn('city', function($row){
    //                     return $row->cityDetail ? $row->cityDetail->city_name : 'N/A';
    //                 })
    //                 ->addColumn('action', function($row){
    //                     return '<a href="' . route('edituniversity', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
    //                                 <i class="bx bx-edit"></i>
    //                             </a>';
    //                 })
    //                 ->rawColumns(['status', 'action'])
    //                 ->make(true);
    //         }
    
    //         return view('university.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission')); 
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
        $check_all_permission = $this->checkPermissions('manageuniversity-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageuniversity-read', $role_data);
    
        if ($check_read_permission || $check_all_permission) {
            $write_permission = $this->checkPermissions('manageuniversity-write', $role_data);
            $edit_permission = $this->checkPermissions('manageuniversity-edit', $role_data);
            $delete_permission = $this->checkPermissions('manageuniversity-delete', $role_data);
            
            if ($request->ajax()) {
                $universities = University::with(['countryDetail', 'stateDetail', 'cityDetail'])
                    ->select('id', 'university_name', 'country', 'state', 'city', 'status');

                return DataTables::of($universities)
                    ->addColumn('status', function ($row) {
                        return $row->status == 1 
                            ? '<div class="badge bg-success">Active</div>' 
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->addColumn('country', function ($row) {
                        return $row->countryDetail ? $row->countryDetail->name : 'N/A';
                    })
                    ->addColumn('state', function ($row) {
                        return $row->stateDetail ? $row->stateDetail->name : 'N/A';
                    })
                    ->addColumn('city', function ($row) {
                        return $row->cityDetail ? $row->cityDetail->city_name : 'N/A';
                    })
                    ->addColumn('action', function ($row) {
                        return '<a href="' . route('edituniversity', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;">
                                <i class="bx bx-edit"></i></a>';
                    })
                    ->rawColumns(['status', 'action'])
                    ->filter(function ($query) use ($request) {
                        if (!empty($request->get('search')['value'])) {
                        $search = $request->get('search')['value'];
                        $query->where('id', 'LIKE', "%{$search}%")
                        ->orWhere('university_name', 'LIKE', "%{$search}%")
                        ->orWhereHas('countryDetail', function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");
                        })
                        ->orWhereHas('stateDetail', function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");
                        })
                        ->orWhereHas('cityDetail', function ($q) use ($search) {
                            $q->where('city_name', 'LIKE', "%{$search}%");
                        });
                        }
                    })
                    ->make(true);
                }
            return view('university.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission')); 
        } else {
            return response()->view('errors.error', [
                'error' => '403',
                'heading' => 'Oops! Forbidden',
                'message' => "You don't have permission to access this module"
            ], 403);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function getStates(Request $request)
    {
        $states = State::where('country_id', $request->country_id)->get();
        return response()->json($states);
    }

    public function getCities(Request $request)
    {
        $cities = City::where('state_id', $request->state_id)->get();
        return response()->json($cities);
    }

    public function create()
    {
        $country = Country::all();
        return view('university.add', compact('country'));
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
            'university_name' => 'required',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'status' => 'required',
        ], 
        [
            'university_name.required' => 'University Name is required',
            'country.required' => 'country Name is required',
            'state.required' => 'state Name is required',
            'city.required' => 'city Name is required',
            'status.required' => 'status is required',
        
        ]);
        University::create([
            'university_name' => $request->university_name,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'status' => $request->status,
        ]);
        return redirect()->route('manageuniversity')->with('success','Record Submit Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(university $university)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function FetchStatesOnEdit(Request $request)
    {
        $states = State::where('country_id', $request->country_id)->get();
        return response()->json(['states' => $states]);
    }
    
    public function FetchCitiesOnEdit(Request $request)
    {
        $cities = City::where('state_id', $request->state_id)->get();
        return response()->json(['cities' => $cities]);
    }
    

    public function edit(university $university, Request $request)
    {
        $university = University::findOrFail($request->id);
        $countries = country::where('status', 1)->get();
        return view('university.edit', compact('university','countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, university $university)
    {
        $update_data = array(
            'university_name' => $request->university_name,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'status' => $request->status,
        );
        University::whereid($request->id)->update($update_data);
        return redirect()->route('manageuniversity')->with('success', 'Record Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(university $university)
    {
        //
    }

    // public function unidepart()
    // {
    //     $uniName = University::where('status', 1)->get();
    //     return view('university.unicredentials', compact('uniName'));
    // }
}
