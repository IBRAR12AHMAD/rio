<?php

namespace App\Http\Controllers;
use App\Models\emp_department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $department = emp_department::where('created_by', $user->id)
            ->where('status', 1)
            ->first();
        return view('attendance.manage', compact('department'));
    }

}
