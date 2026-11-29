<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\StoreTrainingCourseRequest;
use App\Http\Requests\Training\StoreTrainingScheduleRequest;
use App\Models\Department;
use App\Models\TrainingCourse;
use App\Models\TrainingSchedule;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        // 1. Metric Counters
        $metrics = [
            'total_courses' => TrainingCourse::count(),
            'active_schedules' => TrainingSchedule::whereIn('status', [
                TrainingSchedule::STATUS_SCHEDULED,
                TrainingSchedule::STATUS_ONGOING,
            ])->count(),
            'total_hours' => TrainingCourse::sum('duration_hours'),
            'completed_schedules' => TrainingSchedule::where('status', TrainingSchedule::STATUS_COMPLETED)->count(),
        ];

        // 2. Query Schedules with filters
        $schedulesQuery = TrainingSchedule::query()->with(['course.department', 'createdBy']);

        if ($request->filled('sch_status')) {
            $schedulesQuery->where('status', $request->query('sch_status'));
        }
        if ($request->filled('sch_course_id')) {
            $schedulesQuery->where('training_course_id', $request->query('sch_course_id'));
        }
        if ($request->filled('sch_search')) {
            $search = $request->query('sch_search');
            $schedulesQuery->where(function ($q) use ($search) {
                $q->where('batch_code', 'like', "%{$search}%")
                    ->orWhere('trainer_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('course', fn ($c) => $c->where('title', 'like', "%{$search}%"));
            });
        }

        $schedules = $schedulesQuery->orderByDesc('start_date')->get();

        // 3. Query Courses with filters
        $coursesQuery = TrainingCourse::query()->with(['department', 'schedules']);

        if ($request->filled('crs_category')) {
            $coursesQuery->where('category', $request->query('crs_category'));
        }
        if ($request->filled('crs_department_id')) {
            $coursesQuery->where('department_id', $request->query('crs_department_id'));
        }
        if ($request->filled('crs_provider_type')) {
            $coursesQuery->where('provider_type', $request->query('crs_provider_type'));
        }
        if ($request->filled('crs_status')) {
            $coursesQuery->where('is_active', $request->query('crs_status') === 'active');
        }
        if ($request->filled('crs_search')) {
            $search = $request->query('crs_search');
            $coursesQuery->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $courses = $coursesQuery->orderBy('category')->orderBy('title')->get();

        // 4. Dropdowns
        $departments = Department::orderBy('name')->get();
        $allActiveCourses = TrainingCourse::where('is_active', true)->orderBy('title')->get();

        return view('training.courses.index', compact(
            'metrics',
            'schedules',
            'courses',
            'departments',
            'allActiveCourses'
        ));
    }

    public function storeCourse(StoreTrainingCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $course = TrainingCourse::create($data);

        $this->auditLog->record(
            $request->user(),
            'training.course_created',
            "Membuat katalog pelatihan baru [{$course->code}] {$course->title}",
            $course,
            $data
        );

        return redirect()->route('training.index')
            ->with('success', "Kursus pelatihan [{$course->code}] '{$course->title}' berhasil ditambahkan ke katalog.");
    }

    public function toggleCourseStatus(Request $request, TrainingCourse $course): RedirectResponse
    {
        $course->update(['is_active' => ! $course->is_active]);
        $statusStr = $course->is_active ? 'diaktifkan' : 'dinonaktifkan';

        $this->auditLog->record(
            $request->user(),
            'training.course_status_toggled',
            "Status katalog pelatihan [{$course->code}] {$statusStr}",
            $course,
            ['is_active' => $course->is_active]
        );

        return redirect()->route('training.index')
            ->with('success', "Katalog pelatihan [{$course->code}] berhasil {$statusStr}.");
    }

    public function storeSchedule(StoreTrainingScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by_user_id'] = $request->user()?->id;

        $schedule = TrainingSchedule::create($data);

        $this->auditLog->record(
            $request->user(),
            'training.schedule_created',
            "Menjadwalkan batch pelatihan {$schedule->batch_code} untuk kursus {$schedule->course->title}",
            $schedule,
            $data
        );

        return redirect()->route('training.index')
            ->with('success', "Jadwal batch pelatihan '{$schedule->batch_code}' berhasil dibuat.");
    }

    public function updateScheduleStatus(Request $request, TrainingSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:scheduled,ongoing,completed,cancelled'],
        ]);

        $oldStatus = $schedule->status;
        $schedule->update(['status' => $validated['status']]);

        $this->auditLog->record(
            $request->user(),
            'training.schedule_status_updated',
            "Mengubah status jadwal batch {$schedule->batch_code} dari {$oldStatus} ke {$validated['status']}",
            $schedule,
            ['old_status' => $oldStatus, 'new_status' => $validated['status']]
        );

        return redirect()->route('training.index')
            ->with('success', "Status jadwal batch '{$schedule->batch_code}' diperbarui menjadi '{$validated['status']}'.");
    }
}
