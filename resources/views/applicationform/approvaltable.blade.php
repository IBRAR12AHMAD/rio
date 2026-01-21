@if ($user->id == $application->created_by || ($showtoAdmin && (int) $showtoAdmin->receivd_by === (int) $user->id))
    @if ($declarationValue || $showApprovalTableAtOrderOneForUser)
    <div class="row mt-3">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header code-header">
                    <h4>Application Approval Process</h4>
                </div>
                <div class="card-body">
                    <div style="background-color: #b3bbb5">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="p-2 mt-1">Application Id = {{ $application->id }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    @foreach ($approvals as $approval)
                                        <th style="background-color: azure;">
                                            {{ $approval->user->name }}-[{{ $approval->user->designation }}]
                                        </th>
                                    @endforeach
                                    <th class="bg-info">Aggregate Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    @foreach ($approvalprocess as $approval)
                                        <td>
                                            @if ($approval->approval_status == 2)
                                                <span class="badge text-bg-warning b-r-0">Pending</span>
                                            @elseif ($approval->approval_status == 1)
                                                <span class="badge text-bg-success b-r-0">Approved</span>
                                            @elseif ($approval->approval_status == 0)
                                                <span class="badge text-bg-danger b-r-0">Rejected</span>
                                            @endif
                                            <hr>
                                            <div class="row g-4">
                                                <div class="col-sm-12">
                                                    @if($approval->approval_status == 1)
                                                    <label class="form-control badge text-bg-light fw-bold mb-1">
                                                        Approval Date and Time
                                                    </label>
                                                    @elseif($approval->approval_status == 0)
                                                    <label class="form-control badge text-bg-light text-danger fw-bold mb-1">
                                                        Rejection Date and Time
                                                    </label>
                                                    @else
                                                    <label class="form-control badge text-bg-light fw-bold mb-1">
                                                        Approval Date and Time
                                                    </label>
                                                    @endif
                                                    </br>
                                                    <p class="form-control-static bg-info text-center text-light rounded">
                                                        @if ($approval->approval_status != 2)
                                                            @if ($approval->approval_status == 1 && $approval->updated_at)
                                                                {{ $approval->updated_at->format('m-d-Y') }}<br>
                                                                {{ $approval->updated_at->format('g:i:s A') }}
                                                            @elseif($approval->approval_status == 0 || ($approval->status == 0 && $approval->updated_at))
                                                                {{ $approval->updated_at->format('m-d-Y') }}<br>
                                                                {{ $approval->updated_at->format('g:i:s A') }}
                                                            @else
                                                                N/A
                                                            @endif
                                                        @else
                                                            <p class="text-center fw-bold rounded bg-warning">---/---
                                                            </p>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                            <hr>
                                            <p class="mb-1 fw-bold">Reason:</p>
                                            <textarea type="text" class="form-control" rows="1" readonly>{{ $approval->reason }}</textarea>
                                        </td>
                                    @endforeach
                                    <td>
                                        @if ($approvalprocess->where('approval_status', 1)->count() == $approvalprocess->count())
                                            <span class="badge text-bg-success b-r-0 mt-3 p-2"> All approved</span>
                                        @else
                                            <span class="badge text-bg-info b-r-0 mt-3 p-2">In Progress</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endif