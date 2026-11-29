<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recruitment\HireCandidateRequest;
use App\Http\Requests\Recruitment\StoreCandidateRequest;
use App\Http\Requests\Recruitment\UpdateCandidateStageRequest;
use App\Models\Branch;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobGrade;
use App\Models\JobVacancy;
use App\Models\Position;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $selectedVacancyId = $request->query('vacancy_id');
        $selectedStage = $request->query('stage');

        $vacancies = JobVacancy::orderByDesc('id')->get();

        $query = Candidate::with('jobVacancy.department', 'jobVacancy.position');

        if ($selectedVacancyId) {
            $query->where('job_vacancy_id', $selectedVacancyId);
        }

        if ($selectedStage) {
            $query->where('stage', $selectedStage);
        }

        $candidates = $query->orderByDesc('id')->paginate(15)->withQueryString();

        $stageCounts = Candidate::query()
            ->when($selectedVacancyId, fn ($q) => $q->where('job_vacancy_id', $selectedVacancyId))
            ->selectRaw('stage, count(*) as total')
            ->groupBy('stage')
            ->pluck('total', 'stage')
            ->toArray();

        return view('recruitment.candidates.index', compact(
            'candidates',
            'vacancies',
            'selectedVacancyId',
            'selectedStage',
            'stageCounts'
        ));
    }

    public function store(StoreCandidateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['candidate_number'] = 'CND-' . now()->format('Ymd') . '-' . str_pad((string) (Candidate::count() + 1), 4, '0', STR_PAD_LEFT);
        $data['applied_date'] = now()->toDateString();
        $data['stage'] = $data['stage'] ?? 'applied';

        $candidate = Candidate::create($data);

        $this->auditLog->record(
            $request->user(),
            'recruitment.candidate_registered',
            "Mendaftarkan kandidat baru {$candidate->candidate_number} - {$candidate->name}.",
            $candidate
        );

        return redirect()
            ->route('recruitment.candidates.index', ['vacancy_id' => $candidate->job_vacancy_id])
            ->with('success', "Kandidat {$candidate->name} ({$candidate->candidate_number}) berhasil ditambahkan ke pipeline.");
    }

    public function updateStage(UpdateCandidateStageRequest $request, Candidate $candidate): RedirectResponse
    {
        $oldStage = $candidate->stage;
        $data = $request->validated();

        $candidate->update($data);

        $this->auditLog->record(
            $request->user(),
            'recruitment.candidate_stage_updated',
            "Memindahkan kandidat {$candidate->candidate_number} dari stage '{$oldStage}' ke '{$candidate->stage}'.",
            $candidate
        );

        return back()->with('success', "Status kandidat {$candidate->name} diperbarui menjadi {$candidate->stage}.");
    }

    public function hireForm(Candidate $candidate): View
    {
        abort_if($candidate->hired_employee_id, 400, 'Kandidat ini sudah diangkat menjadi pegawai.');

        $candidate->load(['jobVacancy.department', 'jobVacancy.position', 'jobVacancy.branch']);

        $company = Company::first();
        $branches = Branch::orderBy('name')->pluck('name', 'id')->toArray();
        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $positions = Position::orderBy('title')->pluck('title', 'id')->toArray();
        $grades = JobGrade::orderBy('level')->get()
            ->mapWithKeys(fn ($g) => [$g->id => "{$g->code} - {$g->name}"])
            ->toArray();
        $managers = Employee::active()->orderBy('full_name')->pluck('full_name', 'id')->toArray();

        $suggestedEmployeeNumber = 'EMP-' . now()->format('Y') . '-' . str_pad((string) (Employee::count() + 1), 4, '0', STR_PAD_LEFT);

        return view('recruitment.candidates.hire', compact(
            'candidate',
            'company',
            'branches',
            'departments',
            'positions',
            'grades',
            'managers',
            'suggestedEmployeeNumber'
        ));
    }

    public function hire(HireCandidateRequest $request, Candidate $candidate): RedirectResponse
    {
        abort_if($candidate->hired_employee_id, 400, 'Kandidat ini sudah diangkat menjadi pegawai.');

        $data = $request->validated();
        $data['employment_status'] = 'active';
        $data['is_active'] = true;

        $employee = DB::transaction(function () use ($data, $candidate, $request) {
            $emp = Employee::create($data);

            $candidate->update([
                'stage' => 'hired',
                'hired_employee_id' => $emp->id,
                'hired_date' => $data['join_date'],
            ]);

            $emp->changeLogs()->create([
                'changed_by_user_id' => $request->user()?->id,
                'event_type' => 'created',
                'summary' => "Pengangkatan pegawai dari kandidat rekrutmen ({$candidate->candidate_number} - {$candidate->name}).",
                'changes' => [
                    'source_candidate_id' => ['old' => null, 'new' => $candidate->id],
                    'candidate_number' => ['old' => null, 'new' => $candidate->candidate_number],
                    'employment_status' => ['old' => null, 'new' => 'active'],
                ],
                'created_at' => now(),
            ]);

            return $emp;
        });

        $this->auditLog->record(
            $request->user(),
            'recruitment.candidate_hired',
            "Mengangkat kandidat {$candidate->candidate_number} ({$candidate->name}) menjadi pegawai {$employee->employee_number}.",
            $employee
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', "Kandidat {$candidate->name} berhasil diangkat menjadi pegawai dengan NIP/Nomor Pegawai {$employee->employee_number}.");
    }
}
