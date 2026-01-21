@extends('layouts.backend.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Document Checklist</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Document Checklist
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Uploaded Checklist Documents</h5>
                    </div>
                    <div class="card-body">
                        @if (!empty($checklistItems))
                            <div class="mb-4">
                                @foreach ($checklistItems as $key => $label)
                                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" disabled
                                                {{ isset($checklistFiles[$key]) ? 'checked' : '' }} id="check-{{ $key }}">
                                            <label class="form-check-label fw-semibold ms-2" for="check-{{ $key }}">
                                                {{ $label }}
                                            </label>
                                        </div>

                                        <div>
                                            @if (isset($checklistFiles[$key]))
                                                @php
                                                    $file = $checklistFiles[$key];
                                                    $ext = pathinfo($file, PATHINFO_EXTENSION);
                                                    $filePath = asset('public/uploads/visa_checklist/' . $file);
                                                @endphp

                                                @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                    <a href="{{ $filePath }}" target="_blank" title="{{ ucfirst(str_replace('_', ' ', $key)) }}">
                                                        <img src="{{ $filePath }}" alt="{{ $key }}" width="60" height="60" style="object-fit: cover; border-radius: 6px;" />
                                                    </a>
                                                @elseif (strtolower($ext) === 'pdf')
                                                    <a href="{{ $filePath }}" target="_blank" class="btn btn-sm btn-outline-primary" title="{{ ucfirst(str_replace('_', ' ', $key)) }}">
                                                        <i class="bx bx-file"></i> View
                                                    </a>
                                                @endif
                                            @else
                                                <span class="text-muted small">No file uploaded</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning">
                                No checklist data found.
                            </div>
                        @endif

                        <div class="mt-4 text-end">
                            <a href="{{ route('managechecklist') }}" class="btn btn-secondary btn-sm">
                                <i class="bx bx-arrow-back"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
@endsection
