<?php

namespace App\Http\Controllers;

use App\Models\DrugApprovalRequest;
use App\Models\DrugRequestCommitteeReview;
use App\Models\HighCostDrug;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DrugRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = $this->filteredQuery($request);

        $requests = $query
            ->with(['drug', 'requester', 'committeeReviews'])
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'pending_committee' => DrugApprovalRequest::where('status', DrugApprovalRequest::STATUS_PENDING_COMMITTEE)->count(),
            'committee_approved' => DrugApprovalRequest::where('status', DrugApprovalRequest::STATUS_COMMITTEE_APPROVED)->count(),
            'executive_approved' => DrugApprovalRequest::whereIn('status', [
                DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED,
                DrugApprovalRequest::STATUS_COMPLETED,
            ])->count(),
            'revision_requested' => DrugApprovalRequest::where('status', DrugApprovalRequest::STATUS_REVISION_REQUESTED)->count(),
            'approved_total_cost' => (float) DrugApprovalRequest::whereIn('status', [
                DrugApprovalRequest::STATUS_COMMITTEE_APPROVED,
                DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED,
                DrugApprovalRequest::STATUS_COMPLETED,
            ])->sum('estimated_total_cost'),
        ];

        $myPendingReviewsCount = 0;
        if ($user->canReviewDrugRequest()) {
            $myPendingReviewsCount = DrugApprovalRequest::where('status', DrugApprovalRequest::STATUS_PENDING_COMMITTEE)
                ->whereDoesntHave('committeeReviews', function ($q) use ($user) {
                    $q->where('reviewer_user_id', $user->id)
                        ->whereColumn('drug_request_committee_reviews.review_round', 'drug_approval_requests.review_round');
                })
                ->count();
        }

        return view('drug-requests.index', compact('requests', 'stats', 'myPendingReviewsCount'));
    }

    public function create(Request $request): View
    {
        $drugs = HighCostDrug::where('is_active', true)
            ->orderBy('clinical_group')
            ->orderBy('generic_name')
            ->get();

        $patients = PatientProfile::orderByDesc('updated_at')->limit(100)->get();

        return view('drug-requests.create', compact('drugs', 'patients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);
        $drug = HighCostDrug::findOrFail($validated['high_cost_drug_id']);
        $isBlank = (bool) $drug->is_blank_template;
        $customDrugName = $isBlank ? trim((string) ($validated['custom_drug_name'] ?? '')) : null;
        if ($isBlank && $customDrugName === '') {
            return back()->withInput()->withErrors([
                'custom_drug_name' => 'กรุณาระบุชื่อยาใหม่ที่ต้องการขออนุมัติ (กรณีเลือกใบเปล่า)',
            ]);
        }

        $isW34 = $isBlank ? $request->boolean('custom_drug_w34') : (bool) $drug->is_w34_listed;
        $paymentClass = DrugApprovalRequest::determinePaymentClassification($validated['rights_type'], $drug, $isW34);

        $monthlyCost = isset($validated['monthly_cost']) && $validated['monthly_cost'] !== ''
            ? (float) $validated['monthly_cost']
            : ($drug->estimated_monthly_cost ?? 0.0);
        $months = (int) $validated['requested_months'];
        $totalCost = round($monthlyCost * $months, 2);

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment_file')) {
            $file = $request->file('attachment_file');
            $attachmentPath = $file->store('due-attachments', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        $dueRows = $this->extractDueHistories($request);

        $drugRequest = DB::transaction(function () use (
            $request,
            $validated,
            $drug,
            $isBlank,
            $customDrugName,
            $isW34,
            $paymentClass,
            $monthlyCost,
            $months,
            $totalCost,
            $attachmentPath,
            $attachmentName,
            $dueRows
        ) {
            $record = DrugApprovalRequest::create([
                'request_number' => DrugApprovalRequest::generateRequestNumber(),
                'requested_by_user_id' => $request->user()->id,
                'patient_profile_id' => $validated['patient_profile_id'] ?? null,
                'high_cost_drug_id' => $drug->id,
                'custom_drug_name' => $customDrugName,
                'custom_drug_group' => $isBlank ? ($validated['custom_drug_group'] ?? null) : null,
                'custom_fda_indication' => $isBlank ? ($validated['custom_fda_indication'] ?? null) : null,
                'hn' => $validated['hn'],
                'patient_name' => $validated['patient_name'],
                'gender' => $validated['gender'] ?? null,
                'weight_kg' => $validated['weight_kg'] ?? null,
                'height_cm' => $validated['height_cm'] ?? null,
                'rights_type' => $validated['rights_type'],
                'payment_classification' => $paymentClass,
                'is_w34_snapshot' => $isW34,
                'cancer_diagnosis' => $validated['cancer_diagnosis'],
                'cancer_stage' => $validated['cancer_stage'] ?? null,
                'checked_indications' => array_values($validated['checked_indications'] ?? []),
                'other_indication' => $validated['other_indication'] ?? null,
                'requested_dose' => $validated['requested_dose'] ?? null,
                'monthly_cost' => $monthlyCost,
                'requested_months' => $months,
                'estimated_total_cost' => $totalCost,
                'planned_start_date' => $validated['planned_start_date'] ?? null,
                'request_type' => $validated['request_type'],
                'renewal_response' => $validated['request_type'] === 'renewal' ? ($validated['renewal_response'] ?? null) : null,
                'ned_reason' => $validated['ned_reason'] ?? null,
                'cpg_protocol_reference' => $validated['cpg_protocol_reference'] ?? $drug->default_cpg_ref,
                'clinical_justification' => $validated['clinical_justification'] ?? null,
                'physician_name' => $validated['physician_name'],
                'physician_license_no' => $validated['physician_license_no'] ?? null,
                'physician_specialty' => $validated['physician_specialty'] ?? null,
                'requested_date' => $validated['requested_date'],
                'attachment_path' => $attachmentPath,
                'attachment_original_name' => $attachmentName,
                'status' => DrugApprovalRequest::STATUS_PENDING_COMMITTEE,
                'required_committee_approvals' => (int) ($validated['required_committee_approvals'] ?? 2),
                'review_round' => 1,
            ]);

            foreach ($dueRows as $row) {
                $record->dueHistories()->create($row);
            }

            return $record;
        });

        return redirect()
            ->route('drug-requests.show', $drugRequest)
            ->with('success', 'ส่งคำขออนุมัติใช้ยา '.$drugRequest->request_number.' เข้าคิวคณะกรรมการตรวจสอบเรียบร้อยแล้ว');
    }

    public function show(Request $request, DrugApprovalRequest $drugRequest): View
    {
        $drugRequest->load([
            'drug',
            'requester',
            'executive',
            'procurementDispatcher',
            'wetSignatureRecorder',
            'dueHistories',
            'committeeReviews.reviewer',
        ]);

        $user = $request->user();
        $currentRoundReviews = $drugRequest->committeeReviews
            ->where('review_round', $drugRequest->review_round)
            ->values();

        $hasReviewedCurrentRound = $currentRoundReviews
            ->contains('reviewer_user_id', $user->id);

        $canEdit = $user->canManageData()
            || ($drugRequest->requested_by_user_id === $user->id && in_array($drugRequest->status, [
                DrugApprovalRequest::STATUS_PENDING_COMMITTEE,
                DrugApprovalRequest::STATUS_REVISION_REQUESTED,
            ], true));

        return view('drug-requests.show', compact(
            'drugRequest',
            'currentRoundReviews',
            'hasReviewedCurrentRound',
            'canEdit'
        ));
    }

    public function edit(Request $request, DrugApprovalRequest $drugRequest): View
    {
        $this->authorizeEdit($request->user(), $drugRequest);

        $drugRequest->load('dueHistories');
        $drugs = HighCostDrug::where('is_active', true)
            ->orWhere('id', $drugRequest->high_cost_drug_id)
            ->orderBy('clinical_group')
            ->orderBy('generic_name')
            ->get();
        $patients = PatientProfile::orderByDesc('updated_at')->limit(100)->get();

        return view('drug-requests.edit', compact('drugRequest', 'drugs', 'patients'));
    }

    public function update(Request $request, DrugApprovalRequest $drugRequest): RedirectResponse
    {
        $this->authorizeEdit($request->user(), $drugRequest);

        $validated = $this->validateRequest($request);
        $drug = HighCostDrug::findOrFail($validated['high_cost_drug_id']);
        $isBlank = (bool) $drug->is_blank_template;
        $customDrugName = $isBlank ? trim((string) ($validated['custom_drug_name'] ?? '')) : null;
        if ($isBlank && $customDrugName === '') {
            return back()->withInput()->withErrors([
                'custom_drug_name' => 'กรุณาระบุชื่อยาใหม่ที่ต้องการขออนุมัติ (กรณีเลือกใบเปล่า)',
            ]);
        }

        $isW34 = $isBlank ? $request->boolean('custom_drug_w34') : (bool) $drug->is_w34_listed;
        $paymentClass = DrugApprovalRequest::determinePaymentClassification($validated['rights_type'], $drug, $isW34);

        $monthlyCost = isset($validated['monthly_cost']) && $validated['monthly_cost'] !== ''
            ? (float) $validated['monthly_cost']
            : ($drug->estimated_monthly_cost ?? 0.0);
        $months = (int) $validated['requested_months'];
        $totalCost = round($monthlyCost * $months, 2);

        $dueRows = $this->extractDueHistories($request);

        DB::transaction(function () use (
            $request,
            $drugRequest,
            $validated,
            $drug,
            $isBlank,
            $customDrugName,
            $isW34,
            $paymentClass,
            $monthlyCost,
            $months,
            $totalCost,
            $dueRows
        ) {
            $updateData = [
                'patient_profile_id' => $validated['patient_profile_id'] ?? null,
                'high_cost_drug_id' => $drug->id,
                'custom_drug_name' => $customDrugName,
                'custom_drug_group' => $isBlank ? ($validated['custom_drug_group'] ?? null) : null,
                'custom_fda_indication' => $isBlank ? ($validated['custom_fda_indication'] ?? null) : null,
                'hn' => $validated['hn'],
                'patient_name' => $validated['patient_name'],
                'gender' => $validated['gender'] ?? null,
                'weight_kg' => $validated['weight_kg'] ?? null,
                'height_cm' => $validated['height_cm'] ?? null,
                'rights_type' => $validated['rights_type'],
                'payment_classification' => $paymentClass,
                'is_w34_snapshot' => $isW34,
                'cancer_diagnosis' => $validated['cancer_diagnosis'],
                'cancer_stage' => $validated['cancer_stage'] ?? null,
                'checked_indications' => array_values($validated['checked_indications'] ?? []),
                'other_indication' => $validated['other_indication'] ?? null,
                'requested_dose' => $validated['requested_dose'] ?? null,
                'monthly_cost' => $monthlyCost,
                'requested_months' => $months,
                'estimated_total_cost' => $totalCost,
                'planned_start_date' => $validated['planned_start_date'] ?? null,
                'request_type' => $validated['request_type'],
                'renewal_response' => $validated['request_type'] === 'renewal' ? ($validated['renewal_response'] ?? null) : null,
                'ned_reason' => $validated['ned_reason'] ?? null,
                'cpg_protocol_reference' => $validated['cpg_protocol_reference'] ?? $drug->default_cpg_ref,
                'clinical_justification' => $validated['clinical_justification'] ?? null,
                'physician_name' => $validated['physician_name'],
                'physician_license_no' => $validated['physician_license_no'] ?? null,
                'physician_specialty' => $validated['physician_specialty'] ?? null,
                'requested_date' => $validated['requested_date'],
                'required_committee_approvals' => (int) ($validated['required_committee_approvals'] ?? $drugRequest->required_committee_approvals),
            ];

            if ($request->hasFile('attachment_file')) {
                $old = $drugRequest->attachment_path;
                $file = $request->file('attachment_file');
                $updateData['attachment_path'] = $file->store('due-attachments', 'public');
                $updateData['attachment_original_name'] = $file->getClientOriginalName();
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
            }

            // If physician is resubmitting a revision_requested form, advance review round and reopen for committee
            if ($drugRequest->status === DrugApprovalRequest::STATUS_REVISION_REQUESTED) {
                $updateData['status'] = DrugApprovalRequest::STATUS_PENDING_COMMITTEE;
                $updateData['review_round'] = $drugRequest->review_round + 1;
            }

            $drugRequest->update($updateData);
            $drugRequest->dueHistories()->delete();
            foreach ($dueRows as $row) {
                $drugRequest->dueHistories()->create($row);
            }
        });

        return redirect()
            ->route('drug-requests.show', $drugRequest)
            ->with('success', 'บันทึกการแก้ไขคำขอใช้ยา '.$drugRequest->request_number.' เรียบร้อยแล้ว');
    }

    public function destroy(DrugApprovalRequest $drugRequest): RedirectResponse
    {
        if ($drugRequest->attachment_path && Storage::disk('public')->exists($drugRequest->attachment_path)) {
            Storage::disk('public')->delete($drugRequest->attachment_path);
        }

        $num = $drugRequest->request_number;
        $drugRequest->delete();

        return redirect()
            ->route('drug-requests.index')
            ->with('success', 'ลบคำขอใช้ยา '.$num.' เรียบร้อยแล้ว');
    }

    public function submitCommitteeReview(Request $request, DrugApprovalRequest $drugRequest): RedirectResponse
    {
        if ($drugRequest->status !== DrugApprovalRequest::STATUS_PENDING_COMMITTEE) {
            return redirect()
                ->route('drug-requests.show', $drugRequest)
                ->with('error', 'คำขอนี้ไม่ได้อยู่ในสถานะรอคณะกรรมการตรวจสอบ');
        }

        $user = $request->user();
        $alreadyReviewed = DrugRequestCommitteeReview::where('drug_approval_request_id', $drugRequest->id)
            ->where('reviewer_user_id', $user->id)
            ->where('review_round', $drugRequest->review_round)
            ->exists();

        if ($alreadyReviewed) {
            return redirect()
                ->route('drug-requests.show', $drugRequest)
                ->with('error', 'คุณได้ลงมติตรวจสอบคำขอนี้ในรอบปัจจุบันไปแล้ว');
        }

        $validated = $request->validate([
            'decision' => ['required', Rule::in(array_keys(DrugRequestCommitteeReview::DECISIONS))],
            'reviewer_committee_type' => ['nullable', Rule::in(array_keys(User::COMMITTEE_TYPES))],
            'is_data_complete' => ['nullable', 'boolean'],
            'is_cpg_compliant' => ['nullable', 'boolean'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ], [
            'decision.required' => 'กรุณาเลือกผลการพิจารณาของกรรมการ',
        ]);

        $reviewerCommitteeType = $user->committee_type ?: ($validated['reviewer_committee_type'] ?? null);
        if (! $reviewerCommitteeType) {
            return back()
                ->withInput()
                ->with('error', 'กรุณาระบุฝ่ายของกรรมการ (กรรมการฝ่ายแพทย์ หรือ กรรมการฝ่ายเภสัชกร) ก่อนลงมติ');
        }

        $isDataComplete = $request->boolean('is_data_complete');
        $isCpgCompliant = $request->boolean('is_cpg_compliant');

        if ($validated['decision'] === 'approved' && (! $isDataComplete || ! $isCpgCompliant)) {
            return back()
                ->withInput()
                ->with('error', 'กรณีอนุมัติใช้ยา กรุณายืนยันทั้งความครบถ้วนของข้อมูล DUE และความสอดคล้องตาม CPG/Protocol');
        }

        if (in_array($validated['decision'], ['revision_requested', 'rejected'], true) && trim((string) ($validated['comment'] ?? '')) === '') {
            return back()
                ->withInput()
                ->with('error', 'กรุณาระบุเหตุผลหรือสิ่งที่ต้องการให้แพทย์แก้ไขเพิ่มเติม');
        }

        if ($validated['decision'] === 'approved') {
            $slotAlreadyApproved = DrugRequestCommitteeReview::where('drug_approval_request_id', $drugRequest->id)
                ->where('review_round', $drugRequest->review_round)
                ->where('decision', 'approved')
                ->where('reviewer_committee_type', $reviewerCommitteeType)
                ->exists();

            if ($slotAlreadyApproved) {
                $slotLabel = User::COMMITTEE_TYPES[$reviewerCommitteeType] ?? $reviewerCommitteeType;

                return redirect()
                    ->route('drug-requests.show', $drugRequest)
                    ->with('error', 'คำขอนี้ผ่านการเห็นชอบจาก'.$slotLabel.'แล้ว กำลังรออีกฝ่ายลงมติให้ครบ (แพทย์ 1 + เภสัชกร 1)');
            }
        }

        DB::transaction(function () use ($drugRequest, $user, $validated, $reviewerCommitteeType, $isDataComplete, $isCpgCompliant) {
            DrugRequestCommitteeReview::create([
                'drug_approval_request_id' => $drugRequest->id,
                'reviewer_user_id' => $user->id,
                'reviewer_committee_type' => $reviewerCommitteeType,
                'review_round' => $drugRequest->review_round,
                'is_data_complete' => $isDataComplete,
                'is_cpg_compliant' => $isCpgCompliant,
                'decision' => $validated['decision'],
                'comment' => $validated['comment'] ?? null,
                'reviewed_at' => now(),
            ]);

            if ($validated['decision'] === 'rejected') {
                $drugRequest->update(['status' => DrugApprovalRequest::STATUS_REJECTED]);
            } elseif ($validated['decision'] === 'revision_requested') {
                $drugRequest->update(['status' => DrugApprovalRequest::STATUS_REVISION_REQUESTED]);
            } else {
                // ต้องผ่านการเห็นชอบครบ 2 ท่าน: กรรมการฝ่ายแพทย์ 1 ท่าน + กรรมการฝ่ายเภสัชกร 1 ท่าน
                $approvedTypes = DrugRequestCommitteeReview::where('drug_approval_request_id', $drugRequest->id)
                    ->where('review_round', $drugRequest->review_round)
                    ->where('decision', 'approved')
                    ->pluck('reviewer_committee_type')
                    ->unique();

                if ($approvedTypes->contains(User::COMMITTEE_PHYSICIAN) && $approvedTypes->contains(User::COMMITTEE_PHARMACIST)) {
                    $drugRequest->update(['status' => DrugApprovalRequest::STATUS_COMMITTEE_APPROVED]);
                }
            }
        });

        return redirect()
            ->route('drug-requests.show', $drugRequest)
            ->with('success', 'บันทึกผลการตรวจสอบของคณะกรรมการเรียบร้อยแล้ว');
    }

    public function submitExecutiveDecision(Request $request, DrugApprovalRequest $drugRequest): RedirectResponse
    {
        if (! in_array($drugRequest->status, [
            DrugApprovalRequest::STATUS_COMMITTEE_APPROVED,
            DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED,
        ], true)) {
            return redirect()
                ->route('drug-requests.show', $drugRequest)
                ->with('error', 'คำขอต้องผ่านการตรวจสอบของคณะกรรมการก่อนจึงจะเสนอผู้บริหารพิจารณาได้');
        }

        $validated = $request->validate([
            'executive_decision_type' => ['required', Rule::in(array_keys(DrugApprovalRequest::EXECUTIVE_DECISIONS))],
            'executive_comment' => ['nullable', 'string', 'max:2000'],
        ], [
            'executive_decision_type.required' => 'กรุณาเลือกผลการพิจารณาของผู้บริหาร',
        ]);

        if (in_array($validated['executive_decision_type'], ['approved_other', 'rejected'], true) && trim((string) ($validated['executive_comment'] ?? '')) === '') {
            return back()
                ->withInput()
                ->with('error', 'กรุณาระบุรายละเอียดเพิ่มเติมในช่องหมายเหตุของผู้บริหาร');
        }

        $newStatus = $validated['executive_decision_type'] === 'rejected'
            ? DrugApprovalRequest::STATUS_REJECTED
            : DrugApprovalRequest::STATUS_EXECUTIVE_APPROVED;

        $drugRequest->update([
            'executive_user_id' => $request->user()->id,
            'executive_decision_type' => $validated['executive_decision_type'],
            'executive_comment' => $validated['executive_comment'] ?? null,
            'executive_decided_at' => now(),
            'status' => $newStatus,
        ]);

        return redirect()
            ->route('drug-requests.show', $drugRequest)
            ->with('success', 'บันทึกผลการอนุมัติออนไลน์ของผู้บริหารเรียบร้อยแล้ว');
    }

    public function markDispatched(Request $request, DrugApprovalRequest $drugRequest): RedirectResponse
    {
        if (! $drugRequest->isPrintableForProcurementAndExecutive()) {
            return redirect()
                ->route('drug-requests.show', $drugRequest)
                ->with('error', 'คำขอนี้ยังไม่ผ่านการอนุมัติจากคณะกรรมการ');
        }

        $validated = $request->validate([
            'action' => ['required', Rule::in(['procurement', 'wet_signature'])],
            'dispatch_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['action'] === 'procurement') {
            $drugRequest->update([
                'sent_to_procurement_at' => now(),
                'procurement_dispatched_by' => $request->user()->id,
                'dispatch_notes' => $validated['dispatch_notes'] ?? $drugRequest->dispatch_notes,
            ]);

            return redirect()
                ->route('drug-requests.show', $drugRequest)
                ->with('success', 'บันทึกการส่งสำเนาใบขอใช้ยาให้ฝ่ายจัดซื้อเรียบร้อยแล้ว');
        }

        $drugRequest->update([
            'wet_signature_completed_at' => now(),
            'wet_signature_recorded_by' => $request->user()->id,
            'dispatch_notes' => $validated['dispatch_notes'] ?? $drugRequest->dispatch_notes,
            'status' => DrugApprovalRequest::STATUS_COMPLETED,
        ]);

        return redirect()
            ->route('drug-requests.show', $drugRequest)
            ->with('success', 'บันทึกการลงนามเป็นลายลักษณ์อักษรของผู้บริหารเรียบร้อยแล้ว (ปิดงานสมบูรณ์)');
    }

    public function printDocument(Request $request, DrugApprovalRequest $drugRequest): View
    {
        abort_unless(
            $drugRequest->isPrintableForProcurementAndExecutive(),
            403,
            'สามารถพิมพ์ใบขอใช้ยาได้เมื่อผ่านการเห็นชอบจากกรรมการครบ 2 ท่าน (กรรมการฝ่ายแพทย์ 1 ท่าน และกรรมการฝ่ายเภสัชกร 1 ท่าน) แล้วเท่านั้น'
        );

        $drugRequest->load([
            'drug',
            'requester',
            'executive',
            'dueHistories',
            'committeeReviews.reviewer',
        ]);

        $copyType = $request->input('type') === 'copy' ? 'copy' : 'original';
        $approvedReviews = $drugRequest->committeeReviews
            ->where('review_round', $drugRequest->review_round)
            ->where('decision', 'approved')
            ->values();

        return view('drug-requests.print', compact('drugRequest', 'copyType', 'approvedReviews'));
    }

    public function viewAttachment(DrugApprovalRequest $drugRequest): BinaryFileResponse
    {
        abort_unless(
            $drugRequest->attachment_path && Storage::disk('public')->exists($drugRequest->attachment_path),
            404,
            'ไม่พบไฟล์เอกสารแนบ'
        );

        return response()->file(Storage::disk('public')->path($drugRequest->attachment_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.rawurlencode($drugRequest->request_number.'_attachment.pdf').'"',
        ]);
    }

    public function exportDueCsv(Request $request): StreamedResponse
    {
        $items = $this->filteredQuery($request)
            ->with(['drug', 'dueHistories', 'committeeReviews.reviewer', 'executive'])
            ->orderByDesc('created_at')
            ->get();

        $filename = 'infocops_due_requests_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'เลขที่คำขอ',
                'วันที่ขอ',
                'HN',
                'ชื่อผู้ป่วย',
                'BSA (m2)',
                'สิทธิการรักษา',
                'เงื่อนไขการชำระเงิน (Non-OCPA)',
                'ยาที่ขออนุมัติ',
                'อยู่ในบัญชี ว.34',
                'ขนาดยา',
                'ราคา/เดือน (บาท)',
                'จำนวนเดือน',
                'มูลค่ารวมประมาณการ (บาท)',
                'การวินิจฉัย',
                'ประเภทคำขอ',
                'ผลตอบสนอง (กรณีต่ออายุ)',
                'เหตุผล NED (A-F)',
                'ประวัติการใช้ยาที่ผ่านมา (DUE)',
                'แพทย์ผู้ขอ',
                'เลข ว.',
                'สถานะคำขอ',
                'กรรมการอนุมัติ (ราย)',
                'ผู้บริหารอนุมัติออนไลน์',
                'ส่งฝ่ายจัดซื้อเมื่อ',
                'ลงนามลายลักษณ์อักษรเมื่อ',
            ]);

            foreach ($items as $r) {
                $dueSummary = $r->dueHistories->map(function ($h) {
                    return "L{$h->line_of_therapy}: {$h->previous_drug_regimen}".
                        ($h->duration_or_cycles ? " ({$h->duration_or_cycles})" : '').
                        ($h->treatment_response ? " [{$h->treatment_response}]" : '').
                        ($h->reason_for_discontinuation ? " เหตุผลหยุด: {$h->reason_for_discontinuation}" : '');
                })->implode(' | ');

                fputcsv($handle, [
                    $r->request_number,
                    $r->formatThaiDate($r->requested_date),
                    $r->hn,
                    $r->patient_name,
                    $r->bsa ?? '',
                    $r->rights_type,
                    $r->payment_label,
                    $r->requested_drug_display_name,
                    $r->is_w34_snapshot ? 'อยู่ใน ว.34' : 'ไม่อยู่ใน ว.34',
                    $r->requested_dose ?? '',
                    $r->monthly_cost ?? '',
                    $r->requested_months,
                    $r->estimated_total_cost ?? '',
                    $r->cancer_diagnosis,
                    $r->request_type === 'renewal' ? 'ขอต่ออายุ' : 'ขอใช้ยาครั้งแรก',
                    $r->renewal_response ?? '',
                    $r->ned_reason ?? '',
                    $dueSummary,
                    $r->physician_name,
                    $r->physician_license_no ?? '',
                    $r->status_label,
                    $r->current_approval_count.'/'.$r->required_committee_approvals,
                    $r->executive?->name ?? '',
                    optional($r->sent_to_procurement_at)->format('Y-m-d H:i') ?? '',
                    optional($r->wet_signature_completed_at)->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredQuery(Request $request)
    {
        $query = DrugApprovalRequest::query();

        if ($search = trim((string) $request->input('q', ''))) {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('request_number', 'like', $like)
                    ->orWhere('hn', 'like', $like)
                    ->orWhere('patient_name', 'like', $like)
                    ->orWhere('custom_drug_name', 'like', $like)
                    ->orWhere('cancer_diagnosis', 'like', $like)
                    ->orWhere('physician_name', 'like', $like)
                    ->orWhereHas('drug', function ($dq) use ($like) {
                        $dq->where('generic_name', 'like', $like)
                            ->orWhere('trade_name', 'like', $like);
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($payment = $request->input('payment_classification')) {
            $query->where('payment_classification', $payment);
        }

        if ($request->input('scope') === 'mine') {
            $query->where('requested_by_user_id', $request->user()->id);
        } elseif ($request->input('scope') === 'my_review') {
            $userId = $request->user()->id;
            $query->where('status', DrugApprovalRequest::STATUS_PENDING_COMMITTEE)
                ->whereDoesntHave('committeeReviews', function ($q) use ($userId) {
                    $q->where('reviewer_user_id', $userId)
                        ->whereColumn('drug_request_committee_reviews.review_round', 'drug_approval_requests.review_round');
                });
        }

        return $query;
    }

    private function authorizeEdit(User $user, DrugApprovalRequest $drugRequest): void
    {
        if ($user->canManageData()) {
            return;
        }

        $isOwner = $drugRequest->requested_by_user_id === $user->id;
        $isEditableStatus = in_array($drugRequest->status, [
            DrugApprovalRequest::STATUS_PENDING_COMMITTEE,
            DrugApprovalRequest::STATUS_REVISION_REQUESTED,
        ], true);

        abort_unless($isOwner && $isEditableStatus, 403, 'คุณไม่มีสิทธิ์แก้ไขคำขอใช้ยานี้');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'patient_profile_id' => ['nullable', 'exists:patient_profiles,id'],
            'high_cost_drug_id' => ['required', 'exists:high_cost_drugs,id'],
            'custom_drug_name' => ['nullable', 'string', 'max:200'],
            'custom_drug_group' => ['nullable', Rule::in(DrugApprovalRequest::CUSTOM_DRUG_GROUPS)],
            'custom_fda_indication' => ['nullable', 'string', 'max:3000'],
            'custom_drug_w34' => ['nullable', 'boolean'],
            'hn' => ['required', 'string', 'max:50'],
            'patient_name' => ['required', 'string', 'max:200'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'weight_kg' => ['nullable', 'numeric', 'min:1', 'max:400'],
            'height_cm' => ['nullable', 'numeric', 'min:30', 'max:260'],
            'rights_type' => ['required', Rule::in(DrugApprovalRequest::ALL_RIGHTS)],
            'cancer_diagnosis' => ['required', 'string', 'max:255'],
            'cancer_stage' => ['nullable', 'string', 'max:60'],
            'checked_indications' => ['nullable', 'array'],
            'checked_indications.*' => ['string', 'max:500'],
            'other_indication' => ['nullable', 'string', 'max:2000'],
            'requested_dose' => ['nullable', 'string', 'max:150'],
            'monthly_cost' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'requested_months' => ['required', 'integer', 'min:1', 'max:24'],
            'planned_start_date' => ['nullable', 'date'],
            'request_type' => ['required', Rule::in(['initial', 'renewal'])],
            'renewal_response' => ['nullable', Rule::in(DrugApprovalRequest::RENEWAL_RESPONSES)],
            'ned_reason' => ['nullable', Rule::in(array_keys(DrugApprovalRequest::NED_REASONS))],
            'cpg_protocol_reference' => ['nullable', 'string', 'max:255'],
            'clinical_justification' => ['nullable', 'string', 'max:3000'],
            'physician_name' => ['required', 'string', 'max:150'],
            'physician_license_no' => ['nullable', 'string', 'max:50'],
            'physician_specialty' => ['nullable', 'string', 'max:120'],
            'requested_date' => ['required', 'date'],
            'required_committee_approvals' => ['nullable', 'integer', 'in:2,3'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'due_histories' => ['required', 'array', 'min:1'],
            'due_histories.*.previous_drug_regimen' => ['required', 'string', 'max:255'],
        ], [
            'high_cost_drug_id.required' => 'กรุณาเลือกยารักษามะเร็งมูลค่าสูงที่ต้องการขออนุมัติ',
            'hn.required' => 'กรุณาระบุเลข HN ผู้ป่วย',
            'patient_name.required' => 'กรุณาระบุชื่อ-นามสกุลผู้ป่วย',
            'rights_type.required' => 'กรุณาเลือกสิทธิการรักษา (Non-OCPA)',
            'cancer_diagnosis.required' => 'กรุณาระบุการวินิจฉัยโรคมะเร็ง',
            'physician_name.required' => 'กรุณาระบุชื่อแพทย์ผู้สั่งใช้ยา',
            'due_histories.required' => 'กรุณาระบุข้อมูลการใช้ยาที่ผ่านมาเพื่อทำ DUE อย่างน้อย 1 รายการ (หากไม่เคยได้รับยาให้ระบุ "ไม่เคยได้รับยารักษามะเร็งมาก่อน")',
            'due_histories.*.previous_drug_regimen.required' => 'กรุณาระบุชื่อยา/สูตรยาเดิมในตาราง DUE',
            'attachment_file.uploaded' => 'ไม่สามารถอัปโหลดไฟล์แนบได้ (ขนาดไฟล์อาจเกินขีดจำกัด PHP: '.ini_get('upload_max_filesize').')',
            'attachment_file.mimes' => 'ไฟล์แนบต้องเป็นนามสกุล .pdf เท่านั้น',
        ]);
    }

    private function extractDueHistories(Request $request): array
    {
        $rows = [];
        foreach ((array) $request->input('due_histories', []) as $index => $item) {
            $regimen = trim((string) ($item['previous_drug_regimen'] ?? ''));
            if ($regimen === '') {
                continue;
            }
            $rows[] = [
                'line_of_therapy' => max(1, (int) ($item['line_of_therapy'] ?? ($index + 1))),
                'previous_drug_regimen' => $regimen,
                'duration_or_cycles' => trim((string) ($item['duration_or_cycles'] ?? '')) ?: null,
                'treatment_response' => trim((string) ($item['treatment_response'] ?? '')) ?: null,
                'reason_for_discontinuation' => trim((string) ($item['reason_for_discontinuation'] ?? '')) ?: null,
                'adverse_events_notes' => trim((string) ($item['adverse_events_notes'] ?? '')) ?: null,
            ];
        }

        return $rows;
    }
}
