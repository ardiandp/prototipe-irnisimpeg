<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\ApprovalInboxController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Asset\AssetAssignmentController;
use App\Http\Controllers\Asset\AssetController;
use App\Http\Controllers\Career\CareerTransitionController;
use App\Http\Controllers\Discipline\DisciplinaryActionController;
use App\Http\Controllers\Document\EmployeeDocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\Ess\EssDashboardController;
use App\Http\Controllers\Ess\EssProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Organization\BranchController;
use App\Http\Controllers\Organization\DepartmentController;
use App\Http\Controllers\Organization\OrganizationStructureController;
use App\Http\Controllers\Organization\PositionController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Attendance\AttendanceCorrectionController;
use App\Http\Controllers\Attendance\OvertimeController;
use App\Http\Controllers\Attendance\ShiftController;
use App\Http\Controllers\Attendance\ShiftScheduleController;
use App\Http\Controllers\Leave\LeaveRequestController;
use App\Http\Controllers\Leave\LeaveTypeController;
use App\Http\Controllers\Offboarding\OffboardingController;
use App\Http\Controllers\Onboarding\OnboardingController;
use App\Http\Controllers\Performance\PerformanceAppraisalController;
use App\Http\Controllers\Performance\PerformancePeriodController;
use App\Http\Controllers\Training\TrainingController;
use App\Http\Controllers\Training\TrainingParticipantController;
use App\Http\Controllers\Recruitment\CandidateController;
use App\Http\Controllers\Recruitment\CandidateInterviewController;
use App\Http\Controllers\Recruitment\RecruitmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::prefix('ess')->name('ess.')->middleware('permission:ess.view')->group(function () {
        Route::get('/', [EssDashboardController::class, 'index'])->name('index');
        Route::get('/profile', [EssProfileController::class, 'show'])->name('profile.show');
        Route::post('/profile/request', [EssProfileController::class, 'storeRequest'])->name('profile.request');
    });

    Route::get('/approvals', [ApprovalInboxController::class, 'index'])
        ->middleware('permission:approval.view')
        ->name('approvals.index');
    Route::post('/approvals/{approvalRequest}/decide', [ApprovalInboxController::class, 'decide'])
        ->middleware('permission:approval.act')
        ->name('approvals.decide');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::prefix('admin')->name('admin.')->middleware('permission:admin.view')->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    Route::prefix('recruitment')->name('recruitment.')->group(function () {
        Route::middleware('permission:recruitment.view')->group(function () {
            Route::get('/', [RecruitmentController::class, 'index'])->name('index');
            Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
            Route::get('/interviews', [CandidateInterviewController::class, 'index'])->name('interviews.index');
        });

        Route::middleware('permission:recruitment.manage')->group(function () {
            Route::post('/manpower-requests', [RecruitmentController::class, 'storeManpowerRequest'])->name('manpower.store');
            Route::post('/vacancies', [RecruitmentController::class, 'storeVacancy'])->name('vacancies.store');
            Route::patch('/vacancies/{vacancy}/status', [RecruitmentController::class, 'updateVacancyStatus'])->name('vacancies.status');
            Route::post('/candidates', [CandidateController::class, 'store'])->name('candidates.store');
            Route::patch('/candidates/{candidate}/stage', [CandidateController::class, 'updateStage'])->name('candidates.stage');
            Route::post('/interviews', [CandidateInterviewController::class, 'store'])->name('interviews.store');
            Route::patch('/interviews/{interview}/evaluate', [CandidateInterviewController::class, 'evaluate'])->name('interviews.evaluate');
            Route::get('/candidates/{candidate}/hire', [CandidateController::class, 'hireForm'])->name('candidates.hire-form');
            Route::post('/candidates/{candidate}/hire', [CandidateController::class, 'hire'])->name('candidates.hire');
        });
    });

    Route::prefix('onboarding')->name('onboarding.')->group(function () {
        Route::middleware('permission:onboarding.view')->group(function () {
            Route::get('/', [OnboardingController::class, 'index'])->name('index');
            Route::get('/{checklist}', [OnboardingController::class, 'show'])->name('show');
        });

        Route::middleware('permission:onboarding.manage')->group(function () {
            Route::post('/', [OnboardingController::class, 'store'])->name('store');
            Route::post('/{checklist}/tasks', [OnboardingController::class, 'storeTask'])->name('tasks.store');
            Route::patch('/tasks/{task}/status', [OnboardingController::class, 'updateTaskStatus'])->name('tasks.status');
        });
    });

    Route::prefix('offboarding')->name('offboarding.')->group(function () {
        Route::middleware('permission:onboarding.view')->group(function () {
            Route::get('/', [OffboardingController::class, 'index'])->name('index');
            Route::get('/{checklist}', [OffboardingController::class, 'show'])->name('show');
        });

        Route::middleware('permission:onboarding.manage')->group(function () {
            Route::post('/', [OffboardingController::class, 'store'])->name('store');
            Route::post('/{checklist}/tasks', [OffboardingController::class, 'storeTask'])->name('tasks.store');
            Route::patch('/tasks/{task}/status', [OffboardingController::class, 'updateTaskStatus'])->name('tasks.status');
            Route::patch('/{checklist}/complete-exit', [OffboardingController::class, 'completeExit'])->name('complete-exit');
        });
    });

    Route::prefix('shifts')->name('shifts.')->group(function () {
        Route::middleware('permission:shift.view')->group(function () {
            Route::get('/', [ShiftController::class, 'index'])->name('index');
            Route::get('/roster', [ShiftScheduleController::class, 'index'])->name('roster.index');
        });

        Route::middleware('permission:shift.manage')->group(function () {
            Route::post('/', [ShiftController::class, 'store'])->name('store');
            Route::patch('/{shift}/toggle', [ShiftController::class, 'toggleStatus'])->name('toggle');
            Route::post('/holidays', [ShiftController::class, 'storeHoliday'])->name('holidays.store');
            Route::post('/roster/assign', [ShiftScheduleController::class, 'assign'])->name('roster.assign');
        });
    });

    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::middleware('permission:attendance.view')->group(function () {
            Route::get('/', [AttendanceController::class, 'index'])->name('index');
            Route::get('/corrections', [AttendanceCorrectionController::class, 'index'])->name('corrections.index');
        });

        Route::middleware('permission:attendance.manage')->group(function () {
            Route::post('/demo-check', [AttendanceController::class, 'processCheckInOut'])->name('demo-check');
            Route::post('/corrections', [AttendanceCorrectionController::class, 'store'])->name('corrections.store');
        });
    });

    Route::prefix('leaves')->name('leaves.')->group(function () {
        Route::middleware('permission:leave.view')->group(function () {
            Route::get('/', [LeaveRequestController::class, 'index'])->name('requests.index');
            Route::get('/types', [LeaveTypeController::class, 'index'])->name('types.index');
            Route::post('/requests', [LeaveRequestController::class, 'store'])->name('requests.store');
        });

        Route::middleware('permission:leave.manage')->group(function () {
            Route::post('/types', [LeaveTypeController::class, 'store'])->name('types.store');
            Route::patch('/types/{type}/toggle', [LeaveTypeController::class, 'toggleStatus'])->name('types.toggle');
            Route::post('/balances/adjust', [LeaveTypeController::class, 'adjustBalance'])->name('balances.adjust');
        });
    });

    Route::prefix('overtime')->name('overtime.')->group(function () {
        Route::middleware('permission:overtime.view')->group(function () {
            Route::get('/', [OvertimeController::class, 'index'])->name('index');
            Route::post('/', [OvertimeController::class, 'store'])->name('store');
        });
    });

    Route::prefix('performance')->name('performance.')->group(function () {
        Route::middleware('permission:performance.view')->group(function () {
            Route::get('/', fn () => redirect()->route('performance.periods.index'))->name('index');
            Route::get('/periods', [PerformancePeriodController::class, 'index'])->name('periods.index');
            Route::get('/appraisals', [PerformanceAppraisalController::class, 'index'])->name('appraisals.index');
            Route::get('/appraisals/{appraisal}', [PerformanceAppraisalController::class, 'show'])->name('appraisals.show');
            Route::post('/appraisals/{appraisal}/self-assessment', [PerformanceAppraisalController::class, 'submitSelfAssessment'])->name('appraisals.self_assessment');
            Route::post('/appraisals/{appraisal}/manager-evaluation', [PerformanceAppraisalController::class, 'submitManagerEvaluation'])->name('appraisals.manager_evaluation');
        });

        Route::middleware('permission:performance.manage')->group(function () {
            Route::post('/periods', [PerformancePeriodController::class, 'storePeriod'])->name('periods.store');
            Route::patch('/periods/{period}/status', [PerformancePeriodController::class, 'updatePeriodStatus'])->name('periods.status');
            Route::post('/periods/{period}/indicators', [PerformancePeriodController::class, 'assignIndicators'])->name('periods.assign_indicators');
            Route::post('/indicators', [PerformancePeriodController::class, 'storeIndicator'])->name('indicators.store');
            Route::patch('/indicators/{indicator}/toggle', [PerformancePeriodController::class, 'toggleIndicatorStatus'])->name('indicators.toggle');
            Route::post('/appraisals/generate-batch', [PerformanceAppraisalController::class, 'generateBatch'])->name('appraisals.generate_batch');
        });
    });

    Route::prefix('training')->name('training.')->group(function () {
        Route::middleware('permission:training.view')->group(function () {
            Route::get('/', [TrainingController::class, 'index'])->name('index');
            Route::get('/participants', [TrainingParticipantController::class, 'index'])->name('participants.index');
            Route::put('/participants/{participant}/feedback', [TrainingParticipantController::class, 'submitFeedback'])->name('participants.feedback');
        });

        Route::middleware('permission:training.manage')->group(function () {
            Route::post('/courses', [TrainingController::class, 'storeCourse'])->name('courses.store');
            Route::patch('/courses/{course}/toggle', [TrainingController::class, 'toggleCourseStatus'])->name('courses.toggle');
            Route::post('/schedules', [TrainingController::class, 'storeSchedule'])->name('schedules.store');
            Route::patch('/schedules/{schedule}/status', [TrainingController::class, 'updateScheduleStatus'])->name('schedules.status');
            Route::post('/participants', [TrainingParticipantController::class, 'store'])->name('participants.store');
            Route::put('/participants/{participant}/result', [TrainingParticipantController::class, 'updateResult'])->name('participants.result');
        });
    });

    Route::prefix('career')->name('career.')->group(function () {
        Route::middleware('permission:career.view')->group(function () {
            Route::get('/', [CareerTransitionController::class, 'index'])->name('index');
        });

        Route::middleware('permission:career.manage')->group(function () {
            Route::post('/', [CareerTransitionController::class, 'store'])->name('store');
        });
    });

    Route::prefix('documents')->name('documents.')->group(function () {
        Route::middleware('permission:document.view')->group(function () {
            Route::get('/', [EmployeeDocumentController::class, 'index'])->name('index');
            Route::get('/compliance', [EmployeeDocumentController::class, 'compliance'])->name('compliance');
        });

        Route::middleware('permission:document.manage')->group(function () {
            Route::post('/', [EmployeeDocumentController::class, 'store'])->name('store');
            Route::post('/categories', [EmployeeDocumentController::class, 'storeCategory'])->name('categories.store');
            Route::patch('/categories/{category}/toggle', [EmployeeDocumentController::class, 'toggleCategory'])->name('categories.toggle');
            Route::put('/{document}/verify', [EmployeeDocumentController::class, 'verify'])->name('verify');
        });

        Route::get('/{document}/download', [EmployeeDocumentController::class, 'download'])->name('download');
        Route::get('/{document}/preview', [EmployeeDocumentController::class, 'preview'])->name('preview');
    });

    Route::prefix('discipline')->name('discipline.')->group(function () {
        Route::middleware('permission:discipline.view')->group(function () {
            Route::get('/', [DisciplinaryActionController::class, 'index'])->name('index');
        });

        Route::middleware('permission:discipline.manage')->group(function () {
            Route::post('/', [DisciplinaryActionController::class, 'store'])->name('store');
            Route::patch('/{discipline}/status', [DisciplinaryActionController::class, 'updateStatus'])->name('status');
        });
    });

    Route::prefix('assets')->name('assets.')->group(function () {
        Route::middleware('permission:asset.view')->group(function () {
            Route::get('/', [AssetController::class, 'index'])->name('index');
            Route::get('/assignments', [AssetAssignmentController::class, 'index'])->name('assignments.index');
        });

        Route::middleware('permission:asset.manage')->group(function () {
            Route::post('/', [AssetController::class, 'store'])->name('store');
            Route::put('/{asset}', [AssetController::class, 'update'])->name('update');
            Route::post('/categories', [AssetController::class, 'storeCategory'])->name('categories.store');
            Route::post('/assignments/handover', [AssetAssignmentController::class, 'handover'])->name('assignments.handover');
            Route::put('/assignments/{assignment}/return', [AssetAssignmentController::class, 'processReturn'])->name('assignments.return');
        });
    });

    Route::prefix('organization')->name('organization.')->group(function () {
        Route::middleware('permission:organization.view')->group(function () {
            Route::get('/structure', [OrganizationStructureController::class, 'index'])->name('structure.index');
            Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
            Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
            Route::get('/positions', [PositionController::class, 'index'])->name('positions.index');
        });

        Route::middleware('permission:organization.manage')->group(function () {
            Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
            Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
            Route::post('/positions', [PositionController::class, 'store'])->name('positions.store');
        });
    });

    Route::middleware('permission:employee.manage')->group(function () {
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::patch('/employees/{employee}/deactivate', [EmployeeController::class, 'deactivate'])->name('employees.deactivate');
        Route::post('/employees/{employee}/families', [EmployeeProfileController::class, 'storeFamily'])->name('employees.families.store');
        Route::post('/employees/{employee}/educations', [EmployeeProfileController::class, 'storeEducation'])->name('employees.educations.store');
        Route::post('/employees/{employee}/work-histories', [EmployeeProfileController::class, 'storeWorkHistory'])->name('employees.work-histories.store');
    });

    Route::middleware('permission:employee.view')->group(function () {
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
