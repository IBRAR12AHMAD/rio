@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Departments</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Departments
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        @if (Session::has('success'))
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-22 text-white"><i class='bx bxs-check-circle'></i></div>
                    <div class="ms-3">
                        <div class="text-white">{{ session('success') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @elseif (Session::has('error'))
            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-22 text-white"><i class='bx bxs-message-square-x'></i></div>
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
                    <div class="col-sm-6">
                        <h5 class="card-title">All Records</h5>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ route('adddepartment') }}" class="btn btn-sm btn-primary float-end"><i class="bx bxs-plus-square"></i> Add Department</a>
                    </div>
                </div>
                <hr />
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Department Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Department Name</th>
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
            ajax: "{{ route('managedepartment') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'department_name', name: 'department_name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
            dom: 'Bfrtip', // Specifies the layout (Buttons + Filter + Table + Info + Pagination)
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
        });
    });
</script> --}}
<script>
    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#example2')) {
            $('#example2').DataTable().destroy();
        }
        $('#example2').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('managedepartment') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'department_name', name: 'department_name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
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
</script>
@endsection
