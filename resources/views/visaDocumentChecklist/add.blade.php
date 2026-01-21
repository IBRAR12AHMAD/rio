@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Visa Document Checklist</h4>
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
                        <h5>Visa Document Checklist</h5>
                    </div>
                    <div class="card-body">
                       <form method="POST" action="{{ route('storechecklist') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                            @csrf

                            <div class="row mb-4">
                                <div class="col-md-8">
                                    @foreach ($checklistItems as $key => $label)
                                        <div class="mb-3 checklist-group">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input checklist-toggle" type="checkbox" name="checklistitems[]" value="{{ $key }}" id="check-{{ $key }}" data-target="file-{{ $key }}"
                                                    {{ (is_array(old('checklistitems')) && in_array($key, old('checklistitems'))) ?'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="check-{{ $key }}">
                                                    {{ $label }} <span class="text-danger">*</span>
                                                </label>
                                            </div>

                                            <div id="file-{{ $key }}" class="checklist-upload" style="{{ (is_array(old('checklistitems')) && in_array($key, old('checklistitems'))) ? 'display:block;' : 'display:none;' }}"> Upload file: <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small>
                                                <input type="file" name="checklist_files[{{ $key }}]" class="form-control mt-2 @error('checklist_files.' . $key) is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">

                                                @error('checklist_files.' . $key)
                                                    <span class="text-danger d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="col-md-4">
                                    <div class="alert alert-warning mt-4">
                                        <strong>Guidance:</strong><br>
                                        Make sure your passport is valid for at least 6 months beyond your return date.
                                    </div>
                                    <div class="alert alert-danger">
                                        <strong>Note:</strong><br>
                                        You have selected one or more checklist items. Please ensure you upload the required document for each selected item before submitting the form.
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-success" id="submit-btn">
                                    <i class='bx bx-check-circle'></i> Submit
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('managechecklist') }}'">
                                    <i class="bx bxs-message-square-x"></i> Cancel
                                </button>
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
    document.addEventListener('DOMContentLoaded', function () {
        const toggles = document.querySelectorAll('.checklist-toggle');
        const submitBtn = document.getElementById('submit-btn');

        function updateSubmitVisibility() {
            const allChecked = Array.from(toggles).every(toggle => toggle.checked);
            submitBtn.style.display = allChecked ? 'inline-block' : 'none';
        }

        toggles.forEach(toggle => {
            const targetId = toggle.dataset.target;
            const target = document.getElementById(targetId);
            if (target.querySelector('a')) {
                toggle.checked = true;
                target.style.display = 'block';
            }
            updateSubmitVisibility();

            toggle.addEventListener('change', function () {
                if (this.checked) {
                    target.style.display = 'block';
                } else {
                    target.style.display = 'none';
                    target.querySelector('input[type="file"]').value = '';
                }
                updateSubmitVisibility();
            });
        });
    });
</script>
<script>
document.querySelectorAll('.checklist-toggle').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        const targetId = this.getAttribute('data-target');
        const fileInputDiv = document.getElementById(targetId);
        if(this.checked) {
            fileInputDiv.style.display = 'block';
        } else {
            fileInputDiv.style.display = 'none';
            const input = fileInputDiv.querySelector('input[type="file"]');
            if(input) input.value = '';
        }
    });
});
</script>



@endsection
