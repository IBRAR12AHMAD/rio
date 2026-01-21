@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Module</h4>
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
                        <h5>Edit Module</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatemodule') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $module->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input id="name" type="text" onblur="creat_link(),menus('{{ url('/') }}')" class="form-control" name="module_name"
                                            value="{{ old('module_name', $module->module_name ?? '') }}" placeholder="Enter Module Name">
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ old('status', $module->status ?? '') == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $module->status ?? '') == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row app-form mb-3">
                                <div class="col-xl-6">
                                    <label class="form-label">Icon</label>
                                    <input id="icon" type="text" class="form-control" name="icon" value="{{ old('icon', $module->icon ?? '') }}" placeholder="Enter Icon">
                                    <span class="text-danger">{{ $errors->first('icon') }}</span>
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label">Slug</label>
                                    <input id="permalink" type="text" class="form-control" name="slug" value="{{ old('slug', $module->slug ?? '') }}">
                                </div>
                            </div>
                            <div class="row app-form mb-3">
                                <div class="col-xl-6">
                                    <div class="select_primary">
                                        <label class="form-label">Category</label>
                                        <select name="category_id" class="form-select form-control select2">
                                            <option disabled selected>- Select Category -</option>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ old('category_id', $module->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label">Menu Template</label>
                                    <textarea id="menudescription" name="menu_template" class="form-control">{{ old('menu_template', $module->menu_template ?? '') }}</textarea>
                                </div>
                            </div>
                            <div class="row app-form mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Module Order Number</label>
                                        <input type="number" name="module_order_number" class="form-control"
                                            value="{{ old('module_order_number', $module->module_order_number ?? '') }}" placeholder="Enter Order Number">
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
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Update</button>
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
