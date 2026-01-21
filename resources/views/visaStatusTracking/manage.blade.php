@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Visa Status Tracking</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Visa Status Tracking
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
                        @if (!$userHasRecord)
                            <a href="{{ route('addmanagevisastatus') }}" class="btn btn-primary float-end btn-sm">
                                <i class="bx bxs-plus-square"></i> Add Visa Status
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
                                <th>Application Id</th>
                                <th>Student Name</th>
                                <th>Received Visa Document</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fetchDataOfVisaStatus as $Visa_status_data)
                                <tr>
                                    <td>{{ $Visa_status_data->id }}</td>
                                    <td>{{ $Visa_status_data->application_id }}</td>
                                    <td>{{ $Visa_status_data->StudentName->name ?? $Visa_status_data->StudentName->FullName ?? 'N/A' }}</td>
                                    <td>
                                        @if ($Visa_status_data->visa_received_file)
                                            @php
                                                $ext = pathinfo($Visa_status_data->visa_received_file, PATHINFO_EXTENSION);
                                            @endphp

                                            @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                <a href="{{ asset('public/uploads/Visa Received Document/' . $Visa_status_data->visa_received_file) }}" target="_blank">
                                                    <img src="{{ asset('public/uploads/Visa Received Document/' . $Visa_status_data->visa_received_file) }}" alt="VVisa Received Document" width="60" height="60" style="object-fit: cover; border-radius: 4px;" />
                                                </a>
                                            @elseif(strtolower($ext) === 'pdf')
                                                <a href="{{ asset('public/uploads/Visa Received Document/' . $Visa_status_data->visa_received_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bx bx-file"></i> View File
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($Visa_status_data->visa_received == 1)
                                            <span class="badge bg-success">Visa Received</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Visa status pending</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('viewmanagevisastatus', $Visa_status_data->id) }}" class="btn btn-info mx-1" style="color: #fff;">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 11)
                                                <a class="btn btn-warning mx-1" style="color: #fff;" href="{{ route('editmanagevisastatus', $Visa_status_data->id) }}">
                                                    <i class='bx bx-edit'></i>
                                                </a>
                                            @endif
                                        @endif
                                    </td>

                                </tr>      
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                              <th>#</th>
                                <th>Application Id</th>
                                <th>Student Name</th>
                                <th>Received Visa Document</th>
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
@section('script')
@endsection