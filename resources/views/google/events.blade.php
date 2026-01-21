@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Google Calendar Events</span>
                    <a href="{{ route('google.login') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-google"></i> Connect Google Calendar
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {!! session('success') !!}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-4">
                        @include('partials.schedule-form') {{-- Include your schedule form --}}
                    </div>

                    <h5 class="mb-3">Upcoming Events</h5>
                    @if(count($events) > 0)
                        <div class="list-group">
                            @foreach($events as $event)
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $event->getSummary() }}</h6>
                                        <small>{{ \Carbon\Carbon::parse($event->start->dateTime)->format('M j, Y g:i A') }}</small>
                                    </div>
                                    <p class="mb-1">
                                        @if($event->hangoutLink)
                                            <a href="{{ $event->hangoutLink }}" target="_blank">Join Meeting</a>
                                        @endif
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            No events found in your calendar.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection