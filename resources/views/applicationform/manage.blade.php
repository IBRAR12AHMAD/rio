@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Student Profile Form</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Studet Profile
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
                    @if (is_null($declarationValue) && $isRole10)
                        <div class="col-sm-3">
                            <a href="{{ route('addapplicationform') }}" class="btn btn-primary float-end btn-sm create-profile-btn"><i class="bx bxs-plus-square"></i>
                                @if ($isProfileCreated)
                                    Continue to Complete Profile
                                @else
                                    Create Profile
                                @endif
                            </a>
                        </div>
                    @endif
                    {{-- @if (is_null($declarationValue) && $isRole10)
                        <div class="col-sm-3">
                            <a href="{{ route('addapplicationform') }}" class="btn btn-sm btn-primary float-end"><i class="bx bxs-plus-square"></i> Create Profile</a>
                        </div>
                    @endif --}}
                </div>  
                <hr/>
                {{-- <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Picture</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>Nationality</th>
                                @php $statusHeaderShown = false; @endphp
                                @foreach ($applicationform as $application)
                                    @if ($user->id == $application->created_by || $statusAtOrderNumber && !$statusHeaderShown)
                                        <th>Status</th>
                                        @php $statusHeaderShown = true; @endphp
                                    @endif
                                @endforeach
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applicationform as $application_form)
                                <tr>
                                    <td>{{ $application_form->id }}</td>
                                    <td>
                                        <a href="{{ asset('public/uploads/studentpicture/' . $application_form->student_picture) }}" target="_blank">
                                            <img src="{{ asset('public/uploads/studentpicture/' . $application_form->student_picture) }}" 
                                                 alt="Student Picture" 
                                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                        </a>
                                    </td>
                                    <td>{{ $application_form->student_name }}</td>
                                    <td>{{ $application_form->father_name }}</td>
                                    <td>{{ $application_form->nationality }}</td>
                                    @if ($user->id == $application_form->created_by || $statusAtOrderNumber)
                                        <td>
                                            @php
                                                $approvalStatus = $application_form->approval_process->where('application_id', $application_form->id);
                                                $rejectedStatus = $approvalStatus->where('approval_status', 0)->count() > 0;
                                                $approvedStatus = $approvalStatus->where('status', 3)->count() > 0;
                                                $inProgressStatus = $approvalStatus->where('approval_status', 2)->count() > 0;
                                            @endphp

                                            @if ($rejectedStatus)
                                                <div class="badge bg-danger">Reject</div>
                                            @elseif ($approvedStatus)
                                                <div class="badge bg-success">Approved</div>
                                            @elseif ($inProgressStatus)
                                                <div class="badge bg-warning">In Progress</div>
                                            @endif
                                        </td>
                                    @endif
                                    <td>
                                        @if ($user->id == $application_form->created_by)
                                            @if ($application_form->approval_process->where('approval_status', 0)->count() > 0)
                                                @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                                    <a href="{{ route('editapplicationform', $application_form->id) }}" class="btn btn-warning mx-1" style="color: #fff;">
                                                        <i class="bx bx-edit"></i>
                                                    </a>
                                                @endif
                                            @else
                                                <button class="btn btn-warning mx-1" style="color: #fff;" disabled>
                                                    <i class="bx bx-block"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('viewapplicationform', $application_form->id) }}" class="btn btn-info mx-1" style="color: #fff;">
                                                <i class="lni lni-eye"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Student Picture</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>Nationality</th>
                                @php $statusHeaderShown = false; @endphp
                                @foreach ($applicationform as $application)
                                    @if ($user->id == $application->created_by || $statusAtOrderNumber && !$statusHeaderShown)
                                        <th>Status</th>
                                        @php $statusHeaderShown = true; @endphp
                                    @endif
                                @endforeach
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table> 
                </div> --}}
                <div class="table-responsive">
                      {{-- <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Picture</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>Nationality</th>
                                @php $statusHeaderShown = false; @endphp
                                @foreach ($applicationform as $application)
                                    @if ($user->id == $application->created_by && !$statusHeaderShown)
                                        <th>Status</th>
                                        @php $statusHeaderShown = true; @endphp
                                    @endif
                                @endforeach
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applicationform as $application_form)
                                <tr>
                                    <td>{{ $application_form->id }}</td>
                                    <td>
                                        <a href="{{ asset('public/uploads/studentpicture/' . $application_form->student_picture) }}" target="_blank">
                                            <img src="{{ asset('public/uploads/studentpicture/' . $application_form->student_picture) }}" 
                                                 alt="Student Picture" 
                                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                        </a>
                                    </td>
                                    <td>{{ $application_form->student_name }}</td>
                                    <td>{{ $application_form->father_name }}</td>
                                    <td>{{ $application_form->nationName->name }}</td>
                                    @if ($user->id == $application_form->created_by)
                                    <td>
                                        @php
                                            $approvalStatus = $application_form->approval_process->where('application_id', $application_form->id);
                                            $pendingStatus = $approvalStatus->whereIn('approval_status', [2]);
                                            $approvedStatus = $approvalStatus->where('status', 3);
                                        @endphp
                                    
                                        @if ($pendingStatus->isNotEmpty())
                                        <div class="badge bg-warning">In Progress</div>
                                        @elseif ($approvedStatus->isNotEmpty())
                                            <div class="badge bg-success">Approved</div>
                                        @else
                                            <div class="badge bg-warning">In Progress</div>
                                        @endif
                                    </td>
                                    
                                    @endif
                    
                                    <td>
                                        @if ($user->id == $application_form->created_by)
                                            @if ($application_form->approval_process->where('approval_status', 0)->count() > 0)
                                                @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                                    <a href="{{ route('editapplicationform', $application_form->id) }}" class="btn btn-warning mx-1" style="color: #fff;">
                                                        <i class="bx bx-edit"></i>
                                                    </a>
                                                @endif
                                            @else
                                                <button class="btn btn-warning mx-1" style="color: #fff;" disabled>
                                                    <i class="bx bx-block"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('viewapplicationform', $application_form->id) }}" class="btn btn-info mx-1" style="color: #fff;">
                                                <i class="lni lni-eye"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Student Picture</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>Nationality</th>
                                @php $statusHeaderShown = false; @endphp
                                @foreach ($applicationform as $application)
                                    @if ($user->id == $application->created_by && !$statusHeaderShown)
                                        <th>Status</th>
                                        @php $statusHeaderShown = true; @endphp
                                    @endif
                                @endforeach
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table> --}}
                    <div class="table-responsive">
                        <table id="example2" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student Picture</th>
                                    <th>Name</th>
                                    <th>Father Name</th>
                                    <th>University Email</th>
                                    <th>Student Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
    
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>Student Picture</th>
                                    <th>Name</th>
                                    <th>Father Name</th>
                                    <th>University Email</th>
                                    <th>Student Type</th>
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
</div>
@endsection
@section('script')
{{-- <script>
    $(document).ready(function() {
        if ($.fn.dataTable.isDataTable('#example2')) {
            $('#example2').DataTable().destroy();
        }
        $('#example2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('managestudentprofile') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { 
                    data: 'student_picture',
                    name: 'student_picture',
                    render: function(data) {
                        return `<a href="{{ asset('public/uploads/studentpicture/') }}/${data}" target="_blank">
                                    <img src="{{ asset('public/uploads/studentpicture/') }}/${data}" 
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                </a>`;
                    }
                },
                { data: 'student_name', name: 'student_name' },
                { data: 'father_name', name: 'father_name' },
                { data: 'nationality', name: 'nationality' },
                @if($HiddenstatusHeader->contains('created_by', $user->id))
                { 
                    data: 'status', 
                    name: 'status', 
                    orderable: false, 
                    searchable: false 
                },
                @endif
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
<script>
    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#example2')) {
            $('#example2').DataTable().clear().destroy();
        }
        $('#example2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('managestudentprofile') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'student_picture', name: 'student_picture', orderable: false, searchable: false },
                { data: 'student_name', name: 'student_name' },
                { data: 'father_name', name: 'father_name' },
                { data: 'university_email', name: 'university_email' },
                { data: 'student_category', name: 'student_category', orderable: false, searchable: false },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endsection
