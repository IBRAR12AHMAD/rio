@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Visa Document Checklist</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Visa Document Checklist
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
                            <a href="{{ route('addchecklist') }}" class="btn btn-primary float-end btn-sm">
                                <i class="bx bxs-plus-square"></i> Add Document Checklist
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
                                <th>All Documents</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ManageDataAllData as $checklist_data)
                                <tr>
                                    <td>{{ $checklist_data->id }}</td>
                                    <td>{{ $checklist_data->application_id }}</td>
                                    <td>{{ $checklist_data->sutdentName->name ?? $checklist_data->sutdentName->FullName ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $checklistFiles = json_decode($checklist_data->checklist_files, true);
                                        @endphp

                                        @if (!empty($checklistFiles))
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                @foreach ($checklistFiles as $key => $file)
                                                    @php
                                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                                        $filePath = asset('public/uploads/visa_checklist/' . $file);
                                                    @endphp

                                                    @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                        <a href="{{ $filePath }}" target="_blank" title="{{ ucfirst(str_replace('_', ' ', $key)) }}">
                                                            <img src="{{ $filePath }}" alt="{{ $key }}" width="40" height="40" style="object-fit: cover; border-radius: 4px;" />
                                                        </a>
                                                    @endif
                                                @endforeach
                                            </div>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach ($checklistFiles as $key => $file)
                                                    @php
                                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                                        $filePath = asset('public/uploads/visa_checklist/' . $file);
                                                    @endphp

                                                    @if (strtolower($ext) === 'pdf')
                                                        <a href="{{ $filePath }}" target="_blank" class="btn btn-sm btn-outline-primary" title="{{ ucfirst(str_replace('_', ' ', $key)) }}">
                                                            <i class="bx bx-file"></i> {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                        </a>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif

                                    </td>
                                    <td>
                                        @if ($checklist_data->all_files_submitted == 1)
                                            <span class="badge bg-success">All Document Submitied</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Document pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('viewchecklist', $checklist_data->id) }}" class="btn btn-info mx-1" style="color: #fff;">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 11)
                                                <a class="btn btn-warning mx-1" style="color: #fff;" href="{{ route('editchecklist', $checklist_data->id) }}">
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
                                <th>All Documents</th>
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