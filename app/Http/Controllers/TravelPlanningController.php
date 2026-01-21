<?php

namespace App\Http\Controllers;

use App\Models\TravelPlanning;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TravelPlanningController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data                  = $this->checkRole(Auth::user()->role_id);
        $check_all_permission       = $this->checkPermissions('managetravel-all', $role_data);
        $check_read_permission      = $this->checkPermissions('managetravel-read', $role_data);
        if($check_read_permission == true || $check_all_permission == true){
          $write_permission         = $this->checkPermissions('managetravel-write', $role_data);
          $edit_permission          = $this->checkPermissions('managetravel-edit', $role_data);
          $delete_permission        = $this->checkPermissions('managetravel-delete', $role_data);
        if (in_array(Auth::user()->role_id, [1, 11])) {
            $fetchTravelPlanningData = TravelPlanning::with('StudentName')->get();
        }else{
            $fetchTravelPlanningData = TravelPlanning::where('created_by', Auth::user()->id)->with('StudentName')->get();
        }
        $userHasRecord = TravelPlanning::where('created_by', Auth::user()->id)->exists();
        return view('TravelPlanning.manage', compact('userHasRecord','fetchTravelPlanningData','write_permission','edit_permission','delete_permission','check_all_permission'));
        }else{
            $error = "403";
            $heading = "Oops! Forbidden";
            $message = "You don't have permission to access this module";
            return view('errors.error',compact('message','error','heading'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('TravelPlanning.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'expected_travel_date' => 'required|date',
            'arriving_before_september' => 'required|in:0,1',
            'flight_booking' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'expected_travel_date.required' => 'Please select your expected travel date.',
            'expected_travel_date.date' => 'The travel date must be a valid date.',
            'arriving_before_september.required' => 'Please indicate whether you will arrive before September.',
            'arriving_before_september.in' => 'Invalid option selected for arrival timing.',
            'flight_booking.mimes' => 'The flight booking must be a file of type: JPG, JPEG, PNG, or PDF.',
            'flight_booking.max' => 'The uploaded file may not be greater than 2MB.',
        ]);
        if ($request->arriving_before_september != 1) {
            return back()->withErrors(['arriving_before_september' => 'Only students arriving before September can submit this form. Please contact the International Admissions Office for further assistance.']);
        }
        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $flightBookingFileName = null;
        if ($request->hasFile('flight_booking')) {
            $flightBookingFileName = $request->file('flight_booking')->getClientOriginalName();
            $request->file('flight_booking')->move(public_path('uploads/Flight Bookings'), $flightBookingFileName);
        }
        TravelPlanning::create([
            'created_by' => Auth::id(),
            'application_id' => $application->id,
            'expected_travel_date' => $request->expected_travel_date,
            'arriving_before_september' => $request->arriving_before_september,
            'flight_booking' => $flightBookingFileName,
        ]);

        return redirect()->route('manageplanning')->with('success', 'Travel details submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TravelPlanning $travelPlanning, $id)
    {
        $travel_data = TravelPlanning::findorFail($id);
        return view('TravelPlanning.view', compact('travel_data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TravelPlanning $travelPlanning, $id)
    {
        $Edittravel_data = TravelPlanning::findorFail($id);
        return view('TravelPlanning.edit', compact('Edittravel_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'expected_travel_date' => 'required|date',
            'arriving_before_september' => 'required|boolean',
            'flight_booking' => 'nullable|file|mimes:jpg,jpeg,png,pdf'
        ]);

        $travelData = TravelPlanning::findOrFail($request->id);

        $update_data = [
            'expected_travel_date' => $request->expected_travel_date,
            'arriving_before_september' => $request->arriving_before_september,
        ];

        if ($request->arriving_before_september == 1 && $request->hasFile('flight_booking')) {
            if ($travelData->flight_booking && file_exists(public_path('uploads/Flight Bookings/' . $travelData->flight_booking))) {
                unlink(public_path('uploads/Flight Bookings/' . $travelData->flight_booking));
            }

            $file = $request->file('flight_booking');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('uploads/Flight Bookings'), $filename);
            $update_data['flight_booking'] = $filename;
        }
        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'update_by_admin' : 'created_by'] = Auth::user()->id;

        $travelData->update($update_data);

        return redirect()->route('manageplanning')->with('success', 'Travel planning updated successfully.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TravelPlanning $travelPlanning)
    {
        //
    }
}
