@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Embassy NOC</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Embassy NOC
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
                            <a href="{{ route('addnoc') }}" class="btn btn-primary float-end btn-sm">
                                <i class="bx bxs-plus-square"></i> Add Embassy NOC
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
                                <th>Embassy NOC Document</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fetchDataOfEmbacyNOC as $embacy_noc_data)
                                <tr>
                                    <td>{{ $embacy_noc_data->id }}</td>
                                    <td>{{ $embacy_noc_data->application_id }}</td>
                                    <td>{{ $embacy_noc_data->StudentName->name ?? $embacy_noc_data->StudentName->FullName ?? 'N/A' }}</td>
                                    <td>
                                        @if ($embacy_noc_data->embassy_noc)
                                            @php
                                                $ext = pathinfo($embacy_noc_data->embassy_noc, PATHINFO_EXTENSION);
                                            @endphp

                                            @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                <a href="{{ asset('public/uploads/Embassy NOC Documents/' . $embacy_noc_data->embassy_noc) }}" target="_blank">
                                                    <img src="{{ asset('public/uploads/Embassy NOC Documents/' . $embacy_noc_data->embassy_noc) }}" alt="Embassy NOC Documents" width="60" height="60" style="object-fit: cover; border-radius: 4px;" />
                                                </a>
                                            @elseif(strtolower($ext) === 'pdf')
                                                <a href="{{ asset('public/uploads/Embassy NOC Documents/' . $embacy_noc_data->embassy_noc) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bx bx-file"></i> View File
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($embacy_noc_data->embassy_visa_applied == 1)
                                            <div class="badge bg-success">Embassy NOC Submitied</div>
                                        @else
                                            <div class="badge bg-info">pending</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('viewnoc', $embacy_noc_data->id) }}" class="btn btn-info mx-1" style="color: #fff;">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 11)
                                                <a class="btn btn-warning mx-1" style="color: #fff;" href="{{ route('editnoc', $embacy_noc_data->id) }}">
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
                                <th>Embassy NOC Document</th>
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
{{-- <script>
    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#example2')) {
            $('#example2').DataTable().destroy();
        }
        $('#example2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('manageapplication') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'application_id', name: 'application_id' },
                { data: 'student_name', name: 'UserVisaName.name' },
                { data: 'visa_file', name: 'visa_file', orderable: false, searchable: false },
                { data: 'visa_interview_file', name: 'visa_interview_file', orderable: false, searchable: false },
                { data: 'status', name: 'visa_interview', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
            dom: '<"row"<"col-md-12"l>>' + 
                 '<"row"<"col-md-6"B><"col-md-6"f>>' + 
                 '<"row"<"col-md-12"tr>>' + 
                 '<"row"<"col-md-5"i><"col-md-7"p>>',
            buttons: [
                { extend: 'copyHtml5', text: 'Copy' },
                { extend: 'excelHtml5', text: 'Excel' },
                { extend: 'pdfHtml5', text: 'PDF' },
                { extend: 'print', text: 'Print' }
            ],
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            pageLength: 10,
        });
    });
</script> --}}

@endsection