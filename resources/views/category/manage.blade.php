@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Categories</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Categories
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
                    <div class="col-sm-6">
                        <h5 class="card-title">All Records</h5>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ route('addcategory') }}" class="btn btn-sm btn-primary float-end"><i class="bx bxs-plus-square"></i> Add Category</a>
                    </div>
                </div>
                <hr />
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
                            @foreach ($category as $cat)
                                <tr>
                                    <td><span>{{ $i }}</span></td>
                                    <td>
                                        <div class="products">
                                            <div>
                                                <span>{{ $cat->name }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($cat->status === 1)
                                            <div class="badge bg-success">Active</div>
                                        @else
                                            <div class="badge bg-danger">Inactive</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($edit_permission == 'true' || $check_all_permission == 'true')
                                            <a href="{{ route('editcategory', $cat->id) }}" class="btn btn-warning mx-1" style="color: #fff;">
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
    <!--end page content -->
</div>

@endsection

@section('script')
@endsection
