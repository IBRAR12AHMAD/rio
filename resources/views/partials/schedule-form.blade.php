@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Google Calendar Events</span>
                    @if(session('google_access_token'))
                        <span class="badge bg-success">Connected</span>
                    @else
                        <a href="{{ route('google.login') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-google"></i> Connect Google Calendar
                        </a>
                    @endif
                </div>

                <div class="card-body">
                    @include('partials.schedule-form')

                    <!-- Rest of your events display code -->
                    <h5 class="mb-3 mt-4">Upcoming Events</h5>
                    <form method="POST" action="{{ route('googlecreatemeeting') }}" class="p-4 border rounded-4 shadow-sm bg-white mb-4">
                        @csrf
                        <h4 class="mb-4">📅 Schedule Student Interview</h4>
                    
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Meeting Title</label>
                                <input type="text" id="title" name="title" class="form-control form-control-lg" 
                                       placeholder="e.g., Final Year Viva Interview" required>
                            </div>
                    
                            <div class="col-md-6 mb-3">
                                <label for="student_email" class="form-label">Student Email</label>
                                <input type="email" id="student_email" name="student_email" 
                                       class="form-control form-control-lg" placeholder="e.g., student@university.edu" required>
                            </div>
                    
                            <div class="col-md-6 mb-3">
                                <label for="start_time" class="form-label">Start Time</label>
                                <input type="datetime-local" id="start_time" name="start_time" 
                                       class="form-control form-control-lg" required>
                            </div>
                    
                            <div class="col-md-6 mb-3">
                                <label for="end_time" class="form-label">End Time</label>
                                <input type="datetime-local" id="end_time" name="end_time" 
                                       class="form-control form-control-lg" required>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary btn-sm px-4">
                                <i class="bi bi-calendar-plus me-1"></i> Schedule Interview
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection