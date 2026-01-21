@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Student Application</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Application
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        @if (Session::has('success'))
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-22 text-white"><i class='bx bxs-check-circle'></i>
                    </div>
                    <div class="ms-3">
                        <div class="text-white">{{ session('success') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @elseif(Session::has('error'))
            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-22 text-white"><i class='bx bxs-message-square-x'></i>
                    </div>
                    <div class="ms-3">
                        <div class="text-white">{{ session('error') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-9">
                        <h5 class="card-title">All Records</h5>
                    </div>
                    <div class="col-sm-3">
                        @if (!$hideAddButton)
                            <a href="{{ route('addstudentapplication') }}" class="btn btn-primary float-end btn-sm">
                                <i class="bx bxs-plus-square"></i> Add Application
                            </a>
                        @endif
                    </div>
                </div>  
                <hr/>
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>University</th>
                                <th>Department</th>
                                <th>Program</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($studentapplication as $stu_application)
                                @php
                                    $approvalProcess = \App\Models\ApprovalProcess::where('application_id', $stu_application->student_profile_id)
                                        ->where('order_number', 2)
                                        ->first();
                                    $disableEditButton = $approvalProcess && $approvalProcess->approval_status == 1;
                                    $disableEditButtonForUser = ($stu_application->created_by == Auth::user()->id);
                                @endphp
                                @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                    <tr>
                                        <td>{{ $stu_application->id }}</td>
                                        <td>{{ $stu_application->university->university_name }}</td>
                                        <td>{{ $stu_application->department->department_name }}</td>
                                        <td>{{ $stu_application->program->prog_name }}</td>
                                        <td>
                                            <a href="{{ route('edistudentapplication', $stu_application->id) }}" 
                                            class="btn btn-warning mx-1" 
                                            style="color: #fff; 
                                                    {{ $disableEditButton || $disableEditButtonForUser ? 'pointer-events: none; opacity: 0.6;' : '' }}">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td>{{ $stu_application->id }}</td>
                                        <td>{{ $stu_application->Inbounduniversity->name }}</td>
                                        <td>{{ $stu_application->inbound_department->name }}</td>
                                        <td>{{ $stu_application->inboundprogram->name }}</td>
                                        <td>
                                            <a href="{{ route('edistudentapplication', $stu_application->id) }}" 
                                            class="btn btn-warning mx-1" 
                                            style="color: #fff; 
                                                    {{ $disableEditButton || $disableEditButtonForUser ? 'pointer-events: none; opacity: 0.6;' : '' }}">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                              
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>University</th>
                                <th>Department</th>
                                <th>Program</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
@endsection