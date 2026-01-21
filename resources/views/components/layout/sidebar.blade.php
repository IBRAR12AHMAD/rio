<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <a id="logo-container" href="javascript:;">
            <img id="sidebar-logo" src="{{ asset('public/organizationlogo/riphah-logo.png') }}" class="logo-icon"
                alt="logo icon" style="width: 80%;" />
        </a>
        <div class="mobile-toggle-icon ms-auto" onclick="toggleSidebar()">
            <i class='bx bx-x'></i>
        </div>
    </div>
    <ul class="metismenu {{ in_array(url()->current(), $active_menus ?? []) ? 'show' : '' }}" id="menu">
        <li>
            <a href="{{ route('home') }}" class="nav-link module-tab" data-category="dashboard">
                <div class="parent-icon"><i class="bx bx-home-alt"></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        @if ($collection)
            @php
                $sortedCategories = $categories->sortBy('order_number');
            @endphp
            @foreach ($sortedCategories as $cat)
                @php
                    $shouldHideCategory = in_array($cat->id, $HiddenCategories);
                    if ($cat->name === 'Application') {
                        $applications = \App\Models\ApplicationForm::where('created_by', auth()->id())->get();
                        $hasApproval = false;

                        foreach ($applications as $application) {
                            $approvalProcess = \App\Models\ApprovalProcess::where('application_id', $application->id)
                                ->where('order_number', 1)
                                ->where('approval_status', 1)
                                ->exists();
                            if ($approvalProcess) {
                                $hasApproval = true;
                                break;
                            }
                        }

                        if (!$hasApproval) {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ======================== END Exchange Program Acceptance [OUTBOUND CATEGORY] ============================== */

                    if ($cat->name === 'Exchange Program Acceptance') {
                        if (in_array(Auth::user()->role_id, [1, 11])) {
                            echo '<li class="menu-label">Outbound students</li>';
                        }
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasStudentNo = !empty($user->StudentNo);
                        $SateliteStudent = $user->student_category == 3;
                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif (($isStudent && $hasStudentNo) || $SateliteStudent) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasStatus3 = \App\Models\ApprovalProcess::whereIn('application_id', $applicationIds)
                                    ->where('status', 3)
                                    ->exists();

                                if (!$hasStatus3) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ======================== END Exchange Program Acceptance ============================== */
                    /* ============== VISA APPLICATION PROCESS CATEGORY [OUTBOUND CATEGORY] ======================= */

                    if ($cat->name === 'Visa Application') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasStudentNo = !empty($user->StudentNo);
                        $SateliteStudent = $user->student_category == 3;
                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif (($isStudent && $hasStudentNo) || $SateliteStudent) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasNomination = \App\Models\ExchangeProgramAcceptance::whereIn(
                                    'application_id',
                                    $applicationIds,
                                )
                                    ->where('has_nominated', 1)
                                    ->exists();
                                if (!$hasNomination) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ==================== END VISA APPLICATION PROCESS ==================== */

                    /* ================== Visa Interview Preparation [OUTBOUND CATEGORY] ======================== */
                    if ($cat->name === 'Visa Interview') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasStudentNo = !empty($user->StudentNo);
                        $SateliteStudent = $user->student_category == 3;
                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif (($isStudent && $hasStudentNo) || $SateliteStudent) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasNomination = \App\Models\VisaApplication::whereIn('application_id', $applicationIds)
                                    ->where('visa_interview', 1)
                                    ->exists();
                                if (!$hasNomination) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ============================ END Visa Interview Preparation ============================= */

                    /* ================ Visa Interview Preparation [OUTBOUND CATEGORY] ========================== */
                    if ($cat->name === 'Status Tracking') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasStudentNo = !empty($user->StudentNo);
                        $SateliteStudent = $user->student_category == 3;
                        $shouldHideCategory = true;

                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif (($isStudent && $hasStudentNo) || $SateliteStudent) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');

                            if ($applicationIds->isNotEmpty()) {
                                $interview = \App\Models\VisaInterviewPreparation::whereIn(
                                    'application_id',
                                    $applicationIds,
                                )
                                    ->latest()
                                    ->first();
                                if ($interview) {
                                    $checklist = is_array($interview->checklist)
                                        ? $interview->checklist
                                        : json_decode($interview->checklist ?? '[]', true);

                                    $requiredChecklist = [
                                        'prepared_explanation',
                                        'financial_proof',
                                        'return_confirm',
                                        'reviewed_tips',
                                    ];

                                    if (!array_diff($requiredChecklist, $checklist)) {
                                        $shouldHideCategory = false;
                                    }
                                }
                            }
                        }
                    }

                    /* ============================ END Visa Interview Preparation ============================= */

                    /* =================== Final Travel Preparation [OUTBOUND CATEGORY] =========================== */
                    if ($cat->name === 'Final Travel') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasStudentNo = !empty($user->StudentNo);
                        $SateliteStudent = $user->student_category == 3;
                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif (($isStudent && $hasStudentNo) || $SateliteStudent) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasNomination = \App\Models\VisaStatusTracking::whereIn(
                                    'application_id',
                                    $applicationIds,
                                )
                                    ->where('visa_received', 1)
                                    ->exists();
                                if (!$hasNomination) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ============================ END Final Travel Preparation ============================= */

                    /* ========================= VISA DOCUMENT CHECKLIST [OUTBOUND CATEGORY] ==================================== */
                    if ($cat->name === 'Document Checklist') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasStudentNo = !empty($user->StudentNo);
                        $SateliteStudent = $user->student_category == 3;
                        $shouldHideCategory = true;

                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif (($isStudent && $hasStudentNo) || $SateliteStudent) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');

                            if ($applicationIds->isNotEmpty()) {
                                $interview = \App\Models\FinalTravel::whereIn('application_id', $applicationIds)
                                    ->latest()
                                    ->first();
                                if ($interview) {
                                    $finalChecklist = is_array($interview->finalChecklist)
                                        ? $interview->finalChecklist
                                        : json_decode($interview->finalChecklist ?? '[]', true);

                                    $requiredfinalChecklist = [
                                        'passport',
                                        'student_visa',
                                        'acceptance_letter',
                                        'health_insurance',
                                        'flight_ticket',
                                        'quarantine_proof',
                                    ];

                                    if (!array_diff($requiredfinalChecklist, $finalChecklist)) {
                                        $shouldHideCategory = false;
                                    }
                                }
                            }
                        }
                    }
                    /* ============================ END Final Travel Preparation ============================= */

                    /* ========================= Qualification Equivalence [INBOUND CATEGORY] ==================================== */
                    if ($cat->name === 'Qualification Equivalence') {
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);

                        if ($isAdminOrCoordinator) {
                            echo '<li class="menu-label">Inbound students</li>';
                            $shouldHideCategory = false;
                        } else {
                            $isStudent = in_array('student', array_column($userRole, 'name'));
                            $hasValidStudentCategory = in_array($user->student_category, [1, 2]);
                            $hasStudentNo = empty($user->StudentNo);

                            if ($isStudent && $hasValidStudentCategory && $hasStudentNo) {
                                $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck(
                                    'id',
                                );

                                if ($applicationIds->isEmpty()) {
                                    $shouldHideCategory = true;
                                } else {
                                    $hasStatus3 = \App\Models\ApprovalProcess::whereIn(
                                        'application_id',
                                        $applicationIds,
                                    )
                                        ->where('status', 3)
                                        ->exists();
                                    $shouldHideCategory = !$hasStatus3;
                                }
                            } else {
                                $shouldHideCategory = true;
                            }
                        }
                    }
                    /* ============================ END Qualification Equivalenc ============================= */

                    /* ========================= Eligibility & Admission [INBOUND CATEGORY] ==================================== */
                    if ($cat->name === 'Eligibility & Admission') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasValidStudentCategory = in_array($user->student_category, [1, 2]);

                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif ($isStudent && $hasValidStudentCategory) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasNomination = \App\Models\qualification_equivalence::whereIn(
                                    'application_id',
                                    $applicationIds,
                                )
                                    ->whereNotNull('academic_level')
                                    ->exists();
                                if (!$hasNomination) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ============================ END Eligibility & Admission ============================= */

                    /* ========================= HEC NOC Confirmation [INBOUND CATEGORY] ==================================== */
                    if ($cat->name === 'HEC NOC Confirmation') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasValidStudentCategory = in_array($user->student_category, [1, 2]);

                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif ($isStudent && $hasValidStudentCategory) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasNomination = \App\Models\AdmissionProcess::whereIn(
                                    'application_id',
                                    $applicationIds,
                                )
                                    ->where('hod_approved', 1)
                                    ->exists();
                                if (!$hasNomination) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ============================ END Eligibility & Admission ============================= */

                    /* ========================= Embassy NOC & Visa Application [INBOUND CATEGORY] ==================================== */
                    if ($cat->name === 'Embassy NOC') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasValidStudentCategory = in_array($user->student_category, [1, 2]);

                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif ($isStudent && $hasValidStudentCategory) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasNomination = \App\Models\HecNocConfirmation::whereIn(
                                    'application_id',
                                    $applicationIds,
                                )
                                    ->where('hec_noc_received', 1)
                                    ->exists();
                                if (!$hasNomination) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ============================ END Embassy NOC & Visa Application ============================= */

                    /* =========================== Travel Planning [INBOUND CATEGORY] ================= */
                    if ($cat->name === 'Travel Planning') {
                        $isStudent = in_array('student', array_column($userRole, 'name'));
                        $user = auth()->user();
                        $isAdminOrCoordinator = in_array($user->role_id, [1, 11]);
                        $hasValidStudentCategory = in_array($user->student_category, [1, 2]);

                        if ($isAdminOrCoordinator) {
                            $shouldHideCategory = false;
                        } elseif ($isStudent && $hasValidStudentCategory) {
                            $applicationIds = \App\Models\ApplicationForm::where('created_by', $user->id)->pluck('id');
                            if ($applicationIds->isEmpty()) {
                                $shouldHideCategory = true;
                            } else {
                                $hasNomination = \App\Models\EmbassyNOC::whereIn('application_id', $applicationIds)
                                    ->where('embassy_visa_applied', 1)
                                    ->exists();
                                if (!$hasNomination) {
                                    $shouldHideCategory = true;
                                }
                            }
                        } else {
                            $shouldHideCategory = true;
                        }
                    }
                    /* ============================ END Travel Planning ============================= */
                    $modules_of_this_category = $module_object
                        ->where('status', 1)
                        ->where('category_id', $cat->id)
                        ->whereIn('slug', $collection)
                        ->orderBy('module_order_number')
                        ->get();

                    $hasNoModulesForUser = $modules_of_this_category->isEmpty();
                    $shouldHideCategory = $shouldHideCategory || $hasNoModulesForUser;
                    $active_menus = $modules_of_this_category->pluck('menu_template')->toArray();
                @endphp

                @if (!$shouldHideCategory)
                    <li class="">
                        <a href="javascript:;" class="nav-link category-link has-arrow"
                            data-category="{{ $cat->name }}">
                            <div class="parent-icon">
                                <i class="{{ $cat->icon ?? 'bx bx-category' }}"></i>
                            </div>
                            <div class="menu-title">{{ $cat->name }}</div>
                        </a>
                        <ul class="{{ in_array(url()->current(), $active_menus) ? 'show' : '' }}">
                            @foreach ($modules_of_this_category as $mod)
                                <li class="{{ url()->current() == $mod->menu_template ? 'active' : '' }}">
                                    <a href="{{ $mod->menu_template }}" class="module-tab">
                                        <i class="{{ $mod->icon ?? 'bx bx-cog' }} fs-6"></i>
                                        <span>{{ $mod->module_name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            @endforeach
        @endif
    </ul>
</div>
