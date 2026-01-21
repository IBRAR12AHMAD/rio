<?php

namespace App\Http\Controllers;

use App\Models\FinalTravel;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FinalTravelController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role_data            = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('managetravel-all', $role_data);
        $check_read_permission = $this->checkPermissions('managetravel-read', $role_data);

        if ($check_read_permission == true || $check_all_permission == true) {
            $write_permission  = $this->checkPermissions('managetravel-write', $role_data);
            $edit_permission   = $this->checkPermissions('managetravel-edit', $role_data);
            $delete_permission = $this->checkPermissions('managetravel-delete', $role_data);

            if (in_array(Auth::user()->role_id, [1, 11])) {
                $fetchFinalData = FinalTravel::with('StudentName')->get();
            } else {
                $fetchFinalData = FinalTravel::with('StudentName')->where('created_by', Auth::user()->id)->get();
            }

            $requiredItems = [
                'passport','student_visa','acceptance_letter','health_insurance','flight_ticket','quarantine_proof',
            ];
            foreach ($fetchFinalData as $final_data) {
                $checklist = json_decode($final_data->finalChecklist, true) ?? [];
                $allChecked = !array_diff($requiredItems, $checklist);
                $final_data->checklistComplete = $allChecked;
            }

            $userHasRecord = FinalTravel::where('created_by', Auth::user()->id)->exists();

            return view('finalTravel.manage', compact('fetchFinalData','userHasRecord','write_permission','edit_permission','delete_permission','check_all_permission'
            ));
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
        return view('finalTravel.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $items = [
            'passport',
            'student_visa',
            'acceptance_letter',
            'health_insurance',
            'flight_ticket',
            'quarantine_proof',
        ];
        $rules = [];
        foreach ($items as $item) {
            $rules["finalChecklist.$item"] = 'required|in:1';
        }
        $request->validate($rules, [
            'finalChecklist.*.required' => 'Please check all the items.',
            'finalChecklist.*.in' => 'Each item must be checked.',
        ]);
        $application = ApplicationForm::where('created_by', Auth::id())->first();

        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $checklistData = array_keys($request->input('finalChecklist', []));
        FinalTravel::create([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'finalChecklist' => json_encode($checklistData),
        ]);

        return redirect()->route('managetravel')->with('success', 'Pre-departure checklist submitted successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show(FinalTravel $finalTravel, $id)
    {
        $finalTravel = FinalTravel::findorfail($id);
        return view('finalTravel.view', compact('finalTravel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinalTravel $finalTravel, $id)
    {
        $EditfinalTravel = FinalTravel::findorfail($id);
        return view('finalTravel.edit', compact('EditfinalTravel'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FinalTravel $finalTravel)
    {
        $record = FinalTravel::findOrFail($request->id);
        $items = ['passport','student_visa','acceptance_letter','health_insurance','flight_ticket','quarantine_proof'];
        $rules = [];
        foreach ($items as $item) {
            $rules["finalChecklist.$item"] = 'required|in:1';
        }
        $request->validate($rules, [
            'finalChecklist.*.required' => 'Please check all the items.',
            'finalChecklist.*.in' => 'Each item must be checked.',
        ]);
        $checkedItems = array_keys($request->input('finalChecklist', []));
        $update_data = [
            'finalChecklist' => json_encode($checkedItems),
            'updated_by' => Auth::user()->id,
        ];
        $record->update($update_data);

        return redirect()->route('managetravel')->with('success', 'Pre-departure checklist updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinalTravel $finalTravel)
    {
        //
    }
}
