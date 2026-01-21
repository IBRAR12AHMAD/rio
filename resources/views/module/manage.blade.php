@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Modules</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Modules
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
                <div class="row">
                    <div class="col-sm-8">
                        <h5 class="card-title">All Records</h5>
                    </div>
                    <div class="col-sm-4" style="display:flex;">
                        <a type="button" class="btn btn-secondary" style="margin-right: 1.5rem;" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Change Menus URL
                        </a>
                        <a href="{{ route('addmodule') }}" class="btn btn-primary rounded-0">Add Module</a>
                    </div>
                </div>
                <hr/>
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            @foreach ($modules as $modules_data)
                                <tr>
                                    <td><span>{{ $i }}</span></td>
                                    <td>
                                        <div class="products">
                                            <div>
                                                <span>{{ $modules_data->module_name }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($modules_data->status === 1)
                                            <div class="badge bg-success">Active</div>
                                        @else
                                            <div class="badge bg-danger">Inactive</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('editmodule', $modules_data->id) }}" class="btn btn-warning mx-1" style="color: #fff;">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <?php $i++; ?>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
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
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modules URL</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="changeUrlForm">
                    @csrf
                    <div class="col-12">
                        <label class="form-label">Old URL</label>
                        <input type="text" class="form-control" name="old_url" id="old_url">
                    </div>
                    <div class="col-12 mt-2">
                        <label class="form-label">New URL</label>
                        <input type="text" class="form-control" name="new_url" id="new_url">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="window.location='{{ route('managemodule') }}'">Close</button>
                        <button type="button" class="btn btn-primary" onclick="changeUrl('{{ route('changemoduleurl') }}')">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script>
        function changeUrl(siteurl) {
        var oldurl = $("#old_url").val();
        var newurl = $("#new_url").val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: "POST",
            url: siteurl,
            data: {
                old_url: oldurl,
                new_url: newurl
            },
            success: function(response) {
                if (response.success) {
                    alert("URL changed successfully!");
                    location.reload();
                } else {
                    alert("Failed to update URL: " + response.message);
                }
            },
            error: function(xhr) {
                alert("An error occurred: " + xhr.responseText);
            }
        });
        }

    </script>
@endsection
