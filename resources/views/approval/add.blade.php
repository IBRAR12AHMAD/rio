@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- ... existing breadcrumb and header code ... -->
        
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Create Approval Hierarchy</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storeapprovals') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Employee Name</label>
                                        <select name="user_name" class="form-select form-control select2">
                                            <option selected disabled>- Select Employee -</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" {{ old('user_name') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }}-[{{$user->designation }}]
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('user_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Faculty Name</label>
                                        <select name="faculty_name" class="form-select form-control select2">
                                            <option selected disabled>- Select Faculty -</option>
                                            @foreach ($faculty as $fac)
                                                <option value="{{ $fac->id }}" {{ old('faculty_name') == $fac->id ? 'selected' : '' }}>
                                                    {{ $fac->faculty_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('faculty_name') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row app-form mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Orders</label>
                                        <select name="order_number" class="form-select form-control select2">
                                            <option selected disabled>- Select Order -</option>
                                            @for($i = 1; $i <= 7; $i++)
                                                <option value="{{ $i }}" {{ old('order_number') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                        <span class="text-danger">{{ $errors->first('order_number') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status" id="input7" class="form-select">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row app-form mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="add_to_google_calendar" id="addToGoogleCalendar" value="1" {{ old('add_to_google_calendar') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="addToGoogleCalendar">
                                                Add to Google Calendar
                                            </label>
                                        </div>
                                        <small class="text-muted">Check this box to add approval events to Google Calendar</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class='bx bx-check-circle'></i> Submit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('manageapprovals') }}'">
                                        <i class="bx bxs-message-square-x"></i> Cancel
                                    </button>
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
document.addEventListener('DOMContentLoaded', function() {
    const calendarCheckbox = document.getElementById('addToGoogleCalendar');
    calendarCheckbox.addEventListener('change', function() {
        if(this.checked) {
            console.log('Google Calendar integration enabled');
        }
    });
});
</script>
@endsection