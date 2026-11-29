<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recruitment\StoreJobVacancyRequest;
use App\Http\Requests\Recruitment\StoreManpowerRequest;
use App\Models\Branch;
use App\Models\Department;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Models\Position;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecruitmentController extends Controller
{
    public function __construct(
        private readonly ApprovalWorkflowService $workflow,
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(): View
    {
        $vacancies = JobVacancy::with(['department', 'position', 'branch', 'manpowerRequest'])
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'vacancies_page');

        $manpowerRequests = ManpowerRequest::with(['department', 'position', 'branch', 'requester'])
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'mpr_page');

        $departments = Department::orderBy('name')->pluck('name', 'id')->toArray();
        $positions = Position::orderBy('title')->pluck('title', 'id')->toArray();
        $branches = Branch::orderBy('name')->pluck('name', 'id')->toArray();
        $manpowerOptions = ManpowerRequest::orderByDesc('id')
            ->get()
            ->mapWithKeys(fn ($m) => [$m->id => "{$m->request_number} ({$m->headcount_requested} orang)"])
            ->toArray();

        return view('recruitment.index', compact(
            'vacancies',
            'manpowerRequests',
            'departments',
            'positions',
            'branches',
            'manpowerOptions'
        ));
    }

    public function storeManpowerRequest(StoreManpowerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['request_number'] = 'MPR-' . now()->format('Ymd') . '-' . str_pad((string) (ManpowerRequest::count() + 1), 3, '0', STR_PAD_LEFT);
        $data['requested_by_user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        $mpr = ManpowerRequest::create($data);

        $hrManager = User::whereHas('roles', fn ($q) => $q->where('name', 'hr_manager'))->first();
        $this->workflow->submit(
            requester: $request->user(),
            requestType: 'manpower_request',
            title: "Permintaan Tenaga Kerja {$mpr->request_number}",
            description: $mpr->justification,
            requestable: $mpr,
            explicitApprover: $hrManager
        );

        $this->auditLog->record(
            $request->user(),
            'recruitment.manpower_created',
            "Membuat Manpower Request {$mpr->request_number}.",
            $mpr
        );

        return redirect()
            ->route('recruitment.index')
            ->with('success', "Manpower Request {$mpr->request_number} berhasil diajukan.");
    }

    public function storeVacancy(StoreJobVacancyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = 'VAC-' . now()->format('Ymd') . '-' . str_pad((string) (JobVacancy::count() + 1), 3, '0', STR_PAD_LEFT);
        if ($data['status'] === 'open') {
            $data['published_at'] = now()->toDateString();
        }

        $vacancy = JobVacancy::create($data);

        $this->auditLog->record(
            $request->user(),
            'recruitment.vacancy_created',
            "Membuka lowongan {$vacancy->code} - {$vacancy->title}.",
            $vacancy
        );

        return redirect()
            ->route('recruitment.index')
            ->with('success', "Lowongan {$vacancy->code} berhasil dibuat.");
    }

    public function updateVacancyStatus(Request $request, JobVacancy $vacancy): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        $vacancy->update([
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'open' ? ($vacancy->published_at ?? now()->toDateString()) : $vacancy->published_at,
        ]);

        return redirect()
            ->route('recruitment.index')
            ->with('success', "Status lowongan {$vacancy->code} diperbarui menjadi {$validated['status']}.");
    }
}
