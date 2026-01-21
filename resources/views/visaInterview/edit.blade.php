@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Visa Interview Preparation</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Visa Interview Preparation
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Visa Interview Preparation</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updateinterview') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $EditvisaInterviewPreparation->id }}">

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label d-block mb-2">Please confirm the following before proceeding:</label>

                                    @foreach ($checklistItems as $key => $label)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="checklist[]" value="{{ $key }}" id="check_{{ $key }}"
                                                {{ in_array($key, $userChecklist ?? []) ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="check_{{ $key }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="interview_optional_upload" class="form-label">Visa Interview Appointment Confirmation (Optional) <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                    <input type="file" class="form-control" name="interview_optional_upload" id="interview_optional_upload" accept=".pdf,.jpg,.jpeg,.png">
                                    <span class="text-danger">{{ $errors->first('interview_optional_upload') }}</span>

                                    @if ($uploadFile)
                                        <div class="mt-2">
                                            <label>Current File:</label>
                                            @if (in_array($uploadFile['ext'], ['jpg', 'jpeg', 'png']))
                                                <div><a href="{{ $uploadFile['path'] }}" target="_blank"><img src="{{ $uploadFile['path'] }}" alt="Uploaded File" width="120" style="border-radius: 6px;" /></a></div>
                                            @elseif ($uploadFile['ext'] === 'pdf')
                                                <div><a href="{{ $uploadFile['path'] }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-file"></i> View PDF</a></div>
                                            @else
                                                <span class="text-muted">Unsupported format</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-success" id="submit-btn" style="display: none;">
                                    <i class='bx bx-check-circle'></i> Update
                                </button>
                                <a href="{{ route('manageinterview') }}" class="btn btn-sm btn-secondary">
                                    <i class="bx bxs-message-square-x"></i> Cancel
                                </a>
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
$(document).ready(function () {
    function checkChecklistStatus() {
        const allChecked = $('input[name="checklist[]"]').length === $('input[name="checklist[]"]:checked').length;
        if (allChecked) {
            $('#submit-btn').show();
        } else {
            $('#submit-btn').hide();
        }
    }

    $('input[name="checklist[]"]').on('change', function () {
        checkChecklistStatus();
    });

    checkChecklistStatus();
});
</script>
@endsection
