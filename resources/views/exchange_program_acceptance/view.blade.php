@extends('layouts.backend.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">

       <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Exchange Program Acceptance</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Exchange Program Acceptance
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h5>Acceptance Details</h5>
            </div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-bold">Has Your Home University Nominated You?</label>
                    <p>{{ $exchangeProgramAcceptance->has_nominated ? 'Yes' : 'No' }}</p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @if($exchangeProgramAcceptance->has_nominated)
                            <div class="mb-3">
                                <label class="form-label fw-bold">Student's Nomination Letter</label><br>
                                @if ($exchangeProgramAcceptance->nomination_letter)
                                    @php
                                        $nominationFile = $exchangeProgramAcceptance->nomination_letter;
                                        $nominationPath = asset('public/uploads/nomination letter/' . $nominationFile);
                                        $nominationExt = pathinfo($nominationFile, PATHINFO_EXTENSION);
                                    @endphp

                                    @if(in_array(strtolower($nominationExt), ['jpg','jpeg','png','gif']))
                                        <a href="{{ $nominationPath }}" target="_blank">
                                            <img src="{{ $nominationPath }}" alt="Nomination Letter" width="150" style="object-fit: cover; border-radius: 4px;">
                                        </a>
                                    @elseif(strtolower($nominationExt) === 'pdf')
                                        <a href="{{ $nominationPath }}" target="_blank" class="btn btn-outline-primary">
                                            <i class="bx bx-file"></i> View PDF
                                        </a>
                                    @else
                                        <a href="{{ $nominationPath }}" target="_blank">Download File</a>
                                    @endif
                                @else
                                    <p class="text-muted">No nomination letter uploaded.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                          <div class="mb-3">
                        <label class="form-label fw-bold">Acceptance Letter of Host University</label><br>
                        @if ($exchangeProgramAcceptance->acceptance_letter_host)
                            @php
                                $acceptanceFile = $exchangeProgramAcceptance->acceptance_letter_host;
                                $acceptancePath = asset('public/uploads/Acceptance Letter/' . $acceptanceFile);
                                $acceptanceExt = pathinfo($acceptanceFile, PATHINFO_EXTENSION);
                            @endphp

                            @if(in_array(strtolower($acceptanceExt), ['jpg','jpeg','png','gif']))
                                <a href="{{ $acceptancePath }}" target="_blank">
                                    <img src="{{ $acceptancePath }}" alt="Acceptance Letter" width="150" style="object-fit: cover; border-radius: 4px;">
                                </a>
                            @elseif(strtolower($acceptanceExt) === 'pdf')
                                <a href="{{ $acceptancePath }}" target="_blank" class="btn btn-outline-primary">
                                    <i class="bx bx-file"></i> View PDF
                                </a>
                            @else
                                <a href="{{ $acceptancePath }}" target="_blank">Download File</a>
                            @endif
                        @else
                            <p class="text-muted">No acceptance letter uploaded.</p>
                        @endif
                    </div>
                    </div>
                </div>

                <div class="mb-3 text-end">
                    <a type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('manageexchangeprogram') }}'">
                        <i class="bx bxs-message-square-x"></i> Back
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
