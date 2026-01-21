<?php

namespace App\Http\Controllers;

use App\Models\ExchangeProgramAcceptance;
use App\Models\ApplicationForm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Traits\TraitFunctions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ExchangeProgramAcceptanceController extends Controller
{
    use TraitFunctions;
    /**
     * Display a listing of the resource.
     */
    /*================ simple code fully funcational ================== */
    // public function index()
    // {
    //     $role_data                  = $this->checkRole(Auth::user()->role_id);
    //     $check_all_permission       = $this->checkPermissions('manageexchangeprogram-all', $role_data);
    //     $check_read_permission      = $this->checkPermissions('manageexchangeprogram-read', $role_data);
    //     if($check_read_permission == true || $check_all_permission == true){
    //       $write_permission         = $this->checkPermissions('manageexchangeprogram-write', $role_data);
    //       $edit_permission          = $this->checkPermissions('manageexchangeprogram-edit', $role_data);
    //       $delete_permission        = $this->checkPermissions('manageexchangeprogram-delete', $role_data);
    //       $user = User::where('status', 1)->get();
    //        if (in_array(Auth::user()->role_id, [1, 11])) {
    //             $exchangeProgramAcceptance = ExchangeProgramAcceptance::with('UserName')->get();
    //         } else {
    //             $exchangeProgramAcceptance = ExchangeProgramAcceptance::where('created_by', Auth::user()->id)->with('UserName')->get();
    //         }
    //       $userHasRecord = ExchangeProgramAcceptance::where('created_by', Auth::user()->id)->exists();
    //     return view('exchange_program_acceptance.manage',compact('exchangeProgramAcceptance','userHasRecord','write_permission','edit_permission','delete_permission','check_all_permission'));
    //     }else{
    //         $error = "403";
    //         $heading = "Oops! Forbidden";
    //         $message = "You don't have permission to access this module";
    //         return view('errors.error',compact('message','error','heading'));
    //     }
    // }
    /* ================= code with yajra datatable ================== */
    public function index(Request $request)
    {
        $role_data = $this->checkRole(Auth::user()->role_id);
        $check_all_permission = $this->checkPermissions('manageexchangeprogram-all', $role_data);
        $check_read_permission = $this->checkPermissions('manageexchangeprogram-read', $role_data);

        if ($check_read_permission || $check_all_permission) {
            $write_permission = $this->checkPermissions('manageexchangeprogram-write', $role_data);
            $edit_permission = $this->checkPermissions('manageexchangeprogram-edit', $role_data);
            $delete_permission = $this->checkPermissions('manageexchangeprogram-delete', $role_data);

            if ($request->ajax()) {
                $query = ExchangeProgramAcceptance::with('UserName')->select('id', 'application_id', 'acceptance_letter_host', 'nomination_letter', 'has_nominated', 'created_by');
             
                if (!in_array(Auth::user()->role_id, [1, 11])) {
                    $query->where('created_by', Auth::user()->id);
                }

                return DataTables::of($query)
                    ->addColumn('student_name', fn($row) => $row->UserName->name ?? $row->UserName->FullName ?? 'N/A')
                    ->addColumn('acceptance_letter', function ($row) {
                        $ext = pathinfo($row->acceptance_letter_host, PATHINFO_EXTENSION);
                        if (!$row->acceptance_letter_host) return '<span class="text-muted">N/A</span>';
                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                            return '<a href="' . asset('public/uploads/Acceptance Letter/' . $row->acceptance_letter_host) . '" target="_blank"><img src="' . asset('public/uploads/Acceptance Letter/' . $row->acceptance_letter_host) . '" width="60" height="60" style="object-fit: cover; border-radius: 4px;" /></a>';
                        } elseif (strtolower($ext) === 'pdf') {
                            return '<a href="' . asset('public/uploads/Acceptance Letter/' . $row->acceptance_letter_host) . '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-file"></i> View</a>';
                        }
                        return 'N/A';
                    })
                    ->addColumn('nomination_letter', function ($row) {
                        $ext = pathinfo($row->nomination_letter, PATHINFO_EXTENSION);
                        if (!$row->nomination_letter) return '<span class="text-muted">N/A</span>';
                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                            return '<a href="' . asset('public/uploads/nomination letter/' . $row->nomination_letter) . '" target="_blank"><img src="' . asset('public/uploads/nomination letter/' . $row->nomination_letter) . '" width="60" height="60" style="object-fit: cover; border-radius: 4px;" /></a>';
                        } elseif (strtolower($ext) === 'pdf') {
                            return '<a href="' . asset('public/uploads/nomination letter/' . $row->nomination_letter) . '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-file"></i> View</a>';
                        }
                        return 'N/A';
                    })
                    ->addColumn('status', fn($row) => $row->has_nominated == 1
                        ? '<div class="badge bg-success">submitted</div>'
                        : '<div class="badge bg-warning">pending</div>')
                    ->addColumn('action', function ($row) use ($edit_permission, $check_all_permission) {
                        $btns = '';
                        if ($edit_permission || $check_all_permission) {
                            $btns .= '<a href="' . route('viewexchangeprogram', $row->id) . '" class="btn btn-info mx-1" style="color: #fff;"><i class="bx bx-show"></i></a>';
                            if (in_array(Auth::user()->role_id, [1, 11])) {
                                $btns .= '<a href="' . route('editexchangeprogram', $row->id) . '" class="btn btn-warning mx-1" style="color: #fff;"><i class="bx bx-edit"></i></a>';
                            }
                        }
                        return $btns;
                    })
                    ->rawColumns(['acceptance_letter', 'nomination_letter', 'status', 'action'])
                    ->make(true);
            }
           
            $userHasRecord = ExchangeProgramAcceptance::where('created_by', Auth::user()->id)->exists();

            return view('exchange_program_acceptance.manage', compact(
                'userHasRecord', 'write_permission', 'edit_permission', 'delete_permission', 'check_all_permission'
            ));
        }

        return view('errors.error', [
            'error' => '403',
            'heading' => 'Oops! Forbidden',
            'message' => "You don't have permission to access this module"
        ]);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('exchange_program_acceptance.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'has_nominated' => 'required|in:0,1',
            'acceptance_letter_host' => 'required|file|mimes:jpg,jpeg,png,pdf',
        ], [
            'has_nominated.required' => 'Please select if you have been nominated.',
            'acceptance_letter_host.required' => 'Students must upload the official Letter of Acceptance from the host university.',
            'acceptance_letter_host.mimes' => 'The file must be a JPG, JPEG, PNG, or PDF.',
        ]);
        $application = ApplicationForm::where('created_by', Auth::id())->first();
        if (!$application) {
            return back()->withErrors(['error' => 'No application form found for the current user.']);
        }
        $fileName = $request->file('acceptance_letter_host')->getClientOriginalName();
        $request->file('acceptance_letter_host')->move(public_path('uploads/Acceptance Letter'), $fileName);

        $nominationLetterName = null;
        if ($request->hasFile('nomination_letter')) {
            $nominationLetterName = $request->file('nomination_letter')->getClientOriginalName();
            $request->file('nomination_letter')->move(public_path('uploads/nomination letter'), $nominationLetterName);
        }
        $user = Auth::user();
        $data = [
                'application_id' => $application->id,
                'has_nominated' => $request->has_nominated,
                'acceptance_letter_host' => $fileName,
                'nomination_letter' => $nominationLetterName,
            ];

            if ($user->role_id == 10) {
                $data['created_by'] = $user->id;
                $data['updated_by_admin'] = null;
            } else {
                $data['created_by'] = $user->id;
                $data['updated_by_admin'] = $user->id;
            }

            ExchangeProgramAcceptance::create($data);

        return redirect()->route('manageexchangeprogram')->with('success', 'Record has been inserted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ExchangeProgramAcceptance $exchangeProgramAcceptance, $id)
    {
        $exchangeProgramAcceptance = ExchangeProgramAcceptance::findorFail($id);
        return view('exchange_program_acceptance.view', compact('exchangeProgramAcceptance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExchangeProgramAcceptance $exchangeProgramAcceptance, $id)
    {
        $exchangeProgramAcceptance = ExchangeProgramAcceptance::findOrFail($id);
        return view('exchange_program_acceptance.edit', compact('exchangeProgramAcceptance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExchangeProgramAcceptance $exchangeProgramAcceptance)
    {
        $request->validate([
            'has_nominated' => 'required',
            'acceptance_letter_host' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'nomination_letter' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'has_nominated.required' => 'Please select nomination status',
        ]);

        $record = ExchangeProgramAcceptance::find($request->id);
        $update_data = [
            'has_nominated' => $request->has_nominated,
        ];
        if ($request->hasFile('acceptance_letter_host')) {
            $path = public_path('uploads/Acceptance Letter/');
            if ($record->acceptance_letter_host && File::exists($path . $record->acceptance_letter_host)) {
                File::delete($path . $record->acceptance_letter_host);
            }
            $file = $request->file('acceptance_letter_host');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['acceptance_letter_host'] = $fileName;
        }

        if ($request->hasFile('nomination_letter')) {
            $path = public_path('uploads/nomination letter/');
            if ($record->nomination_letter && File::exists($path . $record->nomination_letter)) {
                File::delete($path . $record->nomination_letter);
            }
            $file = $request->file('nomination_letter');
            $fileName = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $fileName);
            $update_data['nomination_letter'] = $fileName;
        }
        $update_data[in_array(Auth::user()->role_id, [1, 11]) ? 'updated_by_admin' : 'created_by'] = Auth::user()->id;

        $record->update($update_data);

        return redirect()->route('manageexchangeprogram')->with('success', 'Record Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExchangeProgramAcceptance $exchangeProgramAcceptance)
    {
        //
    }
}
