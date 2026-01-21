<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StudentProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
            $student = Student::where('StudentNo', $user->StudentNo)
            ->whereHas('user', function ($query) {
                $query->where('role_id', 10);
            })
            ->first();
        return view('studentprofile.manage', compact('user', 'student'));
    }
}
