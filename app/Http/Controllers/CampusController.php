<?php

namespace App\Http\Controllers;

use App\Models\campus;
use App\Models\city;
use App\Models\country;
use App\Models\state;
use Illuminate\Http\Request;
class CampusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campuses = campus::all();
        return view('campus.manage', compact('campuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $country = country::where('name', 'Pakistan')->first();
        $states = state::where('country_id', $country->id)->pluck('id');
        $cities = city::whereIn('state_id', $states)->where('status', 1)->get();
        return view('campus.add', compact('cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'city' => 'required',
            'status' => 'required',
        ],[
            'name.required' => 'campus name is required',
            'city.required' => 'city name is required',
            'status.required' => 'status is required',
        ]);

        campus::create([
            'name' => $request->name,
            'city' => $request->city,
            'status' => $request->status,
            'campus_code' => $request->campus_code,
        ]);
        return redirect()->route('managecampus')->with('success', 'Campus Add Successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(campus $campus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, campus $campus)
    {
        $country = country::where('name', 'Pakistan')->first();
        $states = state::where('country_id', $country->id)->pluck('id');
        $cities = city::whereIn('state_id', $states)->where('status', 1)->get();
        $campus = campus::findorfail($request->id);
        return view('campus.edit', compact('campus', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Campus $campus)
    {
        $update_data = array(
            'name' => $request->name,
            'city' => $request->city,
            'campus_code' => $request->campus_code,
            'status' => $request->status,
        );
        campus::whereid($request->id)->update($update_data);
        return redirect()->route('managecampus')->with('success', 'Campus Updated Successfully');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(campus $campus)
    {
        //
    }
}
