<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recruitment\EvaluateCandidateInterviewRequest;
use App\Http\Requests\Recruitment\StoreCandidateInterviewRequest;
use App\Models\Candidate;
use App\Models\CandidateInterview;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateInterviewController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {
    }

    public function index(Request $request): View
    {
        $selectedStatus = $request->query('status');
        $selectedCandidateId = $request->query('candidate_id');

        $query = CandidateInterview::with(['candidate.jobVacancy', 'interviewer']);

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        if ($selectedCandidateId) {
            $query->where('candidate_id', $selectedCandidateId);
        }

        $interviews = $query->orderByDesc('scheduled_at')->paginate(15)->withQueryString();

        $candidates = Candidate::orderBy('name')->get();
        $interviewers = User::orderBy('name')->get();

        return view('recruitment.interviews.index', compact(
            'interviews',
            'candidates',
            'interviewers',
            'selectedStatus',
            'selectedCandidateId'
        ));
    }

    public function store(StoreCandidateInterviewRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = 'scheduled';

        $interview = CandidateInterview::create($data);

        // Update candidate stage to interview if currently still in applied / screening
        $candidate = $interview->candidate;
        if (in_array($candidate->stage, ['applied', 'screening'])) {
            $candidate->update(['stage' => 'interview']);
        }

        $this->auditLog->record(
            $request->user(),
            'recruitment.interview_scheduled',
            "Menjadwalkan wawancara ({$interview->interview_type}) untuk kandidat {$candidate->name}.",
            $interview
        );

        return redirect()
            ->route('recruitment.interviews.index')
            ->with('success', "Wawancara untuk kandidat {$candidate->name} berhasil dijadwalkan.");
    }

    public function evaluate(EvaluateCandidateInterviewRequest $request, CandidateInterview $interview): RedirectResponse
    {
        $data = $request->validated();

        $interview->update($data);

        // Synchronize rating to candidate overall rating if present
        if (!empty($data['rating'])) {
            $interview->candidate->update(['rating' => $data['rating']]);
        }

        $this->auditLog->record(
            $request->user(),
            'recruitment.interview_evaluated',
            "Mencatat evaluasi wawancara ({$interview->status}, rekomendasi: {$interview->recommendation}) untuk kandidat {$interview->candidate->name}.",
            $interview
        );

        return back()->with('success', "Evaluasi wawancara untuk {$interview->candidate->name} berhasil disimpan.");
    }
}
