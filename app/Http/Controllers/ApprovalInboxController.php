<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApprovalDecisionRequest;
use App\Models\ApprovalRequest;
use App\Services\ApprovalWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApprovalInboxController extends Controller
{
    public function __construct(private readonly ApprovalWorkflowService $workflow)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ApprovalRequest::class);

        $status = (string) $request->query('status', ApprovalRequest::STATUS_PENDING);
        $type = trim((string) $request->query('request_type', ''));

        $query = ApprovalRequest::with(['requester', 'requesterEmployee', 'department', 'approver'])
            ->forApprover($request->user())
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($type !== '', fn ($q) => $q->where('request_type', $type))
            ->orderByDesc('submitted_at')
            ->orderByDesc('id');

        $approvals = $query->paginate(15)->withQueryString();

        return view('approvals.index', compact('approvals', 'status', 'type'));
    }

    public function decide(ApprovalDecisionRequest $request, ApprovalRequest $approvalRequest): RedirectResponse
    {
        Gate::authorize('act', $approvalRequest);

        if ($approvalRequest->status !== ApprovalRequest::STATUS_PENDING) {
            return redirect()
                ->route('approvals.index')
                ->with('warning', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $decision = $request->validated('decision');
        $notes = $request->validated('decision_notes');

        $this->workflow->decide($approvalRequest, $request->user(), $decision, $notes);

        $label = $decision === ApprovalRequest::STATUS_APPROVED ? 'disetujui' : 'ditolak';

        return redirect()
            ->route('approvals.index')
            ->with('success', "Pengajuan \"{$approvalRequest->title}\" berhasil {$label}.");
    }
}
