<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recruitment\StoreCandidateRequest;
use App\Http\Requests\Recruitment\UpdateCandidateStageRequest;
use App\Models\Candidate;
use App\Models\JobVacancy;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
}
