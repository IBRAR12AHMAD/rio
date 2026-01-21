@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Inbound Departments</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>departments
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
        @endif
        <div class="card">
            <div class="card-body">
                <div class="row d-flex">
                    <div class="col-md-9">
                        <h5>All Records</h5>
                    </div>
                    <div class="col-md-3">
                        <a href="{{route('addinbounddepartment')}}" class="btn btn-primary float-end btn-sm"><i class="bx bxs-plus-square"></i> Add Inbound department</a>
                    </div>
                </div>
                <hr/>
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Department Name</th>
                                <th>Department code</th>
                                <th>University Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fetchinboundDepartment as $dept_data)
                                <tr>
                                    <td>{{ $dept_data->id }}</td>
                                    <td>{{ $dept_data->name }}</td>
                                    <td>{{ $dept_data->department_code }}</td>
                                    <td>{{ $dept_data->InboundDepName->name }}</td>
                                    <td>
                                        @if ($dept_data->status == 1)
                                            <div class="badge bg-success">Active</div>
                                        @else
                                            <div class="badge bg-danger">Inctive</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-warning mx-1" style="color: #fff;" href="{{ route('editinbounddepartment', $dept_data->id) }}">
                                            <i class='bx bx-edit'></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Department Name</th>
                                <th>Department code</th>
                                <th>University Name</th>
                                <th>Status</th>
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