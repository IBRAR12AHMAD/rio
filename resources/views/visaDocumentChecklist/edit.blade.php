@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Visa Document Checklist</h4>
                    <!-- breadcrumb here -->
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
                        <form method="POST" action="{{ route('updatechecklist') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $checklist_data->id }}">
                            <div class="row mb-4">
                                <div class="col-md-9">
                                    @foreach ($checklistStates as $key => $state)
                                        <div class="mb-3 checklist-group">
                                            <div class="row align-items-center mb-1">
                                                <div class="col-md-7">
                                                    <div class="form-check">
                                                        <input class="form-check-input checklist-toggle" type="checkbox"
                                                            name="checklistitems[]" value="{{ $key }}" id="check-{{ $key }}"
                                                            data-target="file-{{ $key }}" {{ $state['isChecked'] ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="check-{{ $key }}">
                                                            {{ $state['label'] }} <span class="text-danger">*</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                @if ($state['filename'])
                                                    <div class="col-md-2">
                                                        @if (in_array(strtolower($state['ext']), ['jpg', 'jpeg', 'png']))
                                                            <a href="{{ $state['filePath'] }}" target="_blank">
                                                                <img src="{{ $state['filePath'] }}" alt="{{ $key }}" width="60" height="60"
                                                                    style="object-fit: cover; border-radius: 6px;" />
                                                            </a>
                                                        @elseif (strtolower($state['ext']) === 'pdf')
                                                            <a href="{{ $state['filePath'] }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                <i class="bx bx-file"></i> View file
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="row" id="file-{{ $key }}" style="{{ $state['isChecked'] ? 'display:block;' : 'display:none;' }}">
                                                <div class="col-md-9">
                                                    <input type="file" name="checklist_files[{{ $key }}]"
                                                        class="form-control mt-1 mb-2 @error('checklist_files.' . $key) is-invalid @enderror"
                                                        accept=".pdf,.jpg,.jpeg,.png">
                                                    @error('checklist_files.' . $key)
                                                        <span class="text-danger d-block">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-3">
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
                                    <i class='bx bx-check-circle'></i> Update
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
