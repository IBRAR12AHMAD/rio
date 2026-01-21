@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Module</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Module
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Create Module</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storemodule') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input id="name" type="text" onblur="creat_link(),menus('{{ url('/') }}')"
                                            class="form-control" name="module_name" value="{{ old('module_name') }}"
                                            placeholder="Enter Module Name" required>
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input id="icon" type="text" value="{{ old('icon') }}" class="form-control"
                                            name="icon" placeholder="Enter Icon">
                                            <span class="text-danger">{{ $errors->first('icon') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input id="permalink" type="text" class="form-control" name="slug"
                                            value="{{ old('slug') }}" placeholder="Enter Slug">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select name="category_id" class="form-select form-control select2">
                                            <option selected disabled>- Select Category -</option>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Menu Template</label>
                                        <textarea id="menudescription" type="text" name="menu_template"
                                            class="form-control" placeholder="Enter Menu Template">{{ old('menu_template') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Module Order Number</label>
                                        <input type="number" name="module_order_number"
                                            value="{{ old('module_order_number') }}" class="form-control"
                                            placeholder="Enter Number to Set Module Order">
                                        @if ($errors->has('module_order_number'))
                                            <div class="mt-1">
                                                <span id="module_order_number" class="text-danger">{{ $errors->first('module_order_number') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Submit</button>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('managemodule') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
    <script>
        function generateSlug() {
            var name = document.getElementById('module_name').value.trim().toLowerCase();
            var slug = name.replace(/\s+/g, '-');
            document.getElementById('slug').value = slug;
        }
        document.getElementById('module_name').addEventListener('input', generateSlug);
    </script>
@endsection
