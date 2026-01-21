<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Faculty;
use App\Models\approval;
use Illuminate\Http\Request;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ApprovalController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageapprovals-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageapprovals-read', $role_data);
    
        if ($check_read_permission || $check_all_permission) {
            $write_permission = $this->checkPermissions('manageapprovals-write', $role_data);
            $edit_permission = $this->checkPermissions('manageapprovals-edit', $role_data);
            $delete_permission = $this->checkPermissions('manageapprovals-delete', $role_data);
    
            if ($request->ajax()) {
                $approvals = Approval::with(['user', 'faculty'])->select('approvals.*');
    
                return DataTables::of($approvals)
                    ->filter(function ($query) use ($request) {
                        if ($request->has('search') && $request->search['value'] !== '') {
                            $searchValue = $request->search['value'];
                            $query->where(function ($q) use ($searchValue) {
                                $q->where('id', 'like', "%{$searchValue}%")
                                  ->orWhereHas('user', function ($subQuery) use ($searchValue) {
                                      $subQuery->where('name', 'like', "%{$searchValue}%")
                                               ->orWhere('designation', 'like', "%{$searchValue}%");
                                  })
                                  ->orWhereHas('faculty', function ($subQuery) use ($searchValue) {
                                      $subQuery->where('faculty_name', 'like', "%{$searchValue}%");
                                  })
                                  ->orWhere('order_number', 'like', "%{$searchValue}%");
                            });
                        }
                    })
                    ->addColumn('employee_name', function ($approval) {
                        return $approval->user ? $approval->user->name . ' (' . $approval->user->designation . ')' : 'N/A';
                    })
                    ->addColumn('faculty_name', function ($approval) {
                        return $approval->faculty ? $approval->faculty->faculty_name : 'N/A';
                    })
                    ->addColumn('status', function ($approval) {
                        return $approval->status == 1
                            ? '<div class="badge bg-success">Active</div>'
                            : '<div class="badge bg-danger">Inactive</div>';
                    })
                    ->addColumn('action', function ($approval) {
                        return '<a class="btn btn-warning mx-1" style="color: #fff;" href="' . route('editapprovals', $approval->id) . '">
                                    <i class="bx bx-edit"></i>
                                </a>';
                    })
                    ->rawColumns(['status', 'action']) 
                    ->make(true);
            }
    
            return view('approval.manage', compact('write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'));
        } else {
            return view('errors.error', [
                'error' => "403",
                'heading' => "Oops! Forbidden",
                'message' => "You don't have permission to access this module"
            ]);
        }
    }    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('status', 1)->get();
        $faculty = Faculty::where('status', 1)->get();
        return view('approval.add', compact('users', 'faculty'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'user_name' => 'required',
    //         'status' => 'required',
    //         'faculty_name' => 'required',
    //         'order_number' => 'required|integer',
    //     ], 
    //     [
    //         'user_name.required' => 'Employee Name is required',
    //         'status.required' => 'Status is required',
    //         'faculty_name.required' => 'Faculty name must be selected',
    //         'order_number.required' => 'Order number must be selected',
    //     ]);

    //     $existingOrder = approval::where('order_number', $request->order_number)->where('faculty_name', $request->faculty_name)->exists();
    //     if ($existingOrder) {
    //         return redirect()->back()->withErrors(['order_number' => 'This Order Number has already been used.']);
    //     }
    //     $highestOrder = approval::max('order_number');
    //     $nextExpectedOrder = $highestOrder ? $highestOrder + 1 : 1;
    
    //     if ($request->order_number != $nextExpectedOrder) {
    //         return redirect()->back()->withErrors(['order_number' => "The next Order Number must be {$nextExpectedOrder}."]);
    //     }
    //     approval::create([
    //         'user_name' => $request->user_name,
    //         'faculty_name' => $request->faculty_name,
    //         'status' => $request->status,
    //         'order_number' => $request->order_number,
    //         'add_to_google_calendar' => $request->add_to_google_calendar,
    //         'created_by' => auth()->id(),
    //     ]);
    
    //     return redirect()->route('manageapprovals')->with('success', 'Record has been successfully submitted.');
    // }
    
    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required',
            'status' => 'required',
            'faculty_name' => 'required',
            'order_number' => 'required|integer|min:1',
        ], 
        [
            'user_name.required' => 'Employee Name is required',
            'status.required' => 'Status is required',
            'faculty_name.required' => 'Faculty name must be selected',
            'order_number.required' => 'Order number must be selected',
        ]);
        $request->flash();
        $existingOrder = approval::where('order_number', $request->order_number)->where('faculty_name', $request->faculty_name)->exists();
        if ($existingOrder) {
            return redirect()->back()->withInput()->withErrors(['order_number' => 'This order number already exists for this faculty.']);
        }
        $approvalCount = approval::where('faculty_name', $request->faculty_name)->count();
        if ($approvalCount === 0 && $request->order_number != 1) {
            return redirect()->back()->withInput()->withErrors(['order_number' => 'New faculty hierarchy must start with order number 1.']);
        }
        if ($approvalCount > 0) {
            $nextOrder = $approvalCount + 1;
            if ($request->order_number != $nextOrder) {
                return redirect()->back()->withInput()->withErrors(['order_number' => "Next order number for this faculty must be {$nextOrder}."]);
            }
        }
        approval::create([
            'user_name' => $request->user_name,
            'faculty_name' => $request->faculty_name,
            'status' => $request->status,
            'order_number' => $request->order_number,
            'add_to_google_calendar' => $request->add_to_google_calendar ?? 0,
            'created_by' => Auth::id(),
        ]);
    
        return redirect()->route('manageapprovals')->with('success', 'Approval hierarchy created successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(approval $approval)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(approval $approval, Request $request)
    {
        $approval = approval::findOrFail($request->id);
        $users = User::where('status', 1)->get();
        $faculty = Faculty::where('status', 1)->get();
        return view('approval.edit', compact('users', 'faculty', 'approval'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, approval $approval)
    {
        $user = Auth::user();
        // $loggedInUser = Auth::user();
        $existingApprovalProcess = approval::find($request->id);
        
        if ($existingApprovalProcess->order_number != $request->order_number) {
            $existingOrderNumbers = approval::where('created_by', $user->id)
                ->pluck('order_number')->toArray();
            $selectedOrderNumber = (int) $request->order_number;
    
            if (in_array($selectedOrderNumber, $existingOrderNumbers)) {
                return redirect()->back()->withErrors(['order_number' => 'You have already selected this order number.']);
            }
    
            $maxOrderNumber = empty($existingOrderNumbers) ? 0 : max($existingOrderNumbers);
            if ($selectedOrderNumber != $maxOrderNumber + 1) {
                return redirect()->back()->withErrors(['order_number' => 'Please select the next order number in sequence.']);
            }
        }

        $update_data = array(
            'created_by' => $user->id,
            'user_name' => $request->user_name,
            'faculty_name' => $request->faculty_name,
            'status' => $request->status,
            'order_number' => $request->order_number,
            'add_to_google_calendar' => $request->add_to_google_calendar ?? 0,
        );
        approval::where('id', $request->id)->update($update_data);
    
        return redirect()->route('manageapprovals')->with('success', 'Record Updated Successfully');
    }

    
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(approval $approval)
    {
        //
    }
}
