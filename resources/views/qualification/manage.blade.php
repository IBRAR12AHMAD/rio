@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Qualification Equivalence</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Qualification Equivalence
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
                    @if (!$userHasRecord)
                        <div class="col-md-3">
                            <a href="{{route('addequivalence')}}" class="btn btn-primary float-end btn-sm"><i class="bx bxs-plus-square"></i> Add Equivalence</a>
                        </div>
                    @endif
                </div>
                <hr/>
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Application id</th>
                                <th>Student Name</th>
                                <th>Acadamic level</th>
                                <th>Equivalence Certificate</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($feetchDataOfEquilance as $eq_data)
                                <tr>
                                    <td>{{ $eq_data->id }}</td>
                                    <td>{{ $eq_data->application_id }}</td>
                                    <td>{{ $eq_data->StudentName->name ?? $eq_data->StudentName->FullName ?? 'N/A' }}</td>
                                    <td>{{ $eq_data->academic_level }}</td>
                                    <td>
                                        @if ($eq_data->equivalence_certificate)
                                            @php
                                                $ext = pathinfo($eq_data->equivalence_certificate, PATHINFO_EXTENSION);
                                            @endphp

                                                @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                    <a href="{{ asset('public/uploads/Qualification Equivalence Certificates/' . $eq_data->equivalence_certificate) }}" target="_blank">
                                                        <img src="{{ asset('public/uploads/Qualification Equivalence Certificates/' . $eq_data->equivalence_certificate) }}" alt="VQualification Equivalence Certificates" width="60" height="60" style="object-fit: cover; border-radius: 4px;" />
                                                    </a>
                                                @elseif(strtolower($ext) === 'pdf')
                                                    <a href="{{ asset('public/uploads/Qualification Equivalence Certificates/' . $eq_data->equivalence_certificate) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="bx bx-file"></i> View File
                                                    </a>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                    </td>
                                    <td>
                                        @if (!empty($eq_data->academic_level))
                                            <div class="badge bg-success">{{ ucfirst($eq_data->academic_level) }} Level Submitted</div>
                                        @else
                                            <div class="badge bg-secondary">Not Provided</div>
                                        @endif
                                    </td>
                                   <td>
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('viewequivalence', $eq_data->id) }}" class="btn btn-info mx-1" style="color: #fff;">
                                                <i class="bx bx-show"></i>
                                            </a>

                                            @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 11)
                                                <a class="btn btn-warning mx-1" style="color: #fff;" href="{{ route('editequivalence', $eq_data->id) }}">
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
                                <th>Application id</th>
                                <th>Student Name</th>
                                <th>Acadamic level</th>
                                <th>Equivalence Certificate</th>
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
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#example2')) {
            $('#example2').DataTable().destroy();
        }
        $('#example2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('manageprogram') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'prog_name', name: 'prog_name' },
                { data: 'department', name: 'department' },
                { data: 'university', name: 'university' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            dom: '<"row"<"col-md-12"l>>' + 
             '<"row"<"col-md-6"B><"col-md-6"f>>' + 
             '<"row"<"col-md-12"tr>>' + 
             '<"row"<"col-md-5"i><"col-md-7"p>>',
            buttons: [
                {
                    extend: 'copyHtml5',
                    text: 'Copy',
                },
                {
                    extend: 'excelHtml5',
                    text: 'Excel',
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                },
                {
                    extend: 'print',
                    text: 'Print',
                }
            ],
            lengthMenu: [ [10, 25, 50, 100], [10, 25, 50, 100] ],
            pageLength: 10,
        });
    });
</script> --}}
@endsection