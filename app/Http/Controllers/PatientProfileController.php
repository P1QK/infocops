<?php

namespace App\Http\Controllers;

use App\Models\PatientMedicationLog;
use App\Models\PatientProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatientProfileController extends Controller
{
    public function index(Request $request): View
    {
        $patients = $this->filteredQuery($request)
            ->withCount('medicationLogs')
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        $in30Days = now()->addDays(30)->toDateString();
        $today = now()->toDateString();

        $summary = [
            'total' => PatientProfile::count(),
            'active' => PatientProfile::where('treatment_status', 'active')->count(),
            'pending' => PatientProfile::where('treatment_status', 'pending_approval')->count(),
            'expiring_soon' => PatientProfile::whereNotNull('approval_expiry_date')
                ->whereIn('treatment_status', ['active', 'pending_approval'])
                ->whereDate('approval_expiry_date', '>=', $today)
                ->whereDate('approval_expiry_date', '<=', $in30Days)
                ->count(),
            'expired' => PatientProfile::whereNotNull('approval_expiry_date')
                ->whereIn('treatment_status', ['active', 'pending_approval'])
                ->whereDate('approval_expiry_date', '<', $today)
                ->count(),
        ];

        return view('patients.index', compact('patients', 'summary'));
    }

    public function create(): View
    {
        return view('patients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePatient($request);

        $patient = PatientProfile::create($validated);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'บันทึกข้อมูลผู้ป่วย HN '.$patient->hn.' ('.$patient->full_name.') เรียบร้อยแล้ว');
    }

    public function show(PatientProfile $patient): View
    {
        $patient->load('medicationLogs');

        $totalCost = (float) $patient->medicationLogs->sum('estimated_cost');

        return view('patients.show', compact('patient', 'totalCost'));
    }

    public function edit(PatientProfile $patient): View
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, PatientProfile $patient): RedirectResponse
    {
        $validated = $this->validatePatient($request);

        $patient->update($validated);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'อัปเดตข้อมูล Profile ผู้ป่วย HN '.$patient->hn.' เรียบร้อยแล้ว');
    }

    public function destroy(PatientProfile $patient): RedirectResponse
    {
        $label = 'HN '.$patient->hn.' ('.$patient->full_name.')';
        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'ลบข้อมูลผู้ป่วย '.$label.' เรียบร้อยแล้ว');
    }

    public function storeMedicationLog(Request $request, PatientProfile $patient): RedirectResponse
    {
        $validated = $request->validate([
            'cycle_number' => ['required', 'string', 'max:50'],
            'dispensed_date' => ['required', 'date'],
            'drug_name' => ['required', 'string', 'max:255'],
            'dose' => ['nullable', 'string', 'max:120'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'approval_ref' => ['nullable', 'string', 'max:120'],
            'pharmacist_name' => ['nullable', 'string', 'max:120'],
            'adverse_events' => ['nullable', 'string', 'max:2000'],
        ], [
            'cycle_number.required' => 'กรุณาระบุรอบการให้ยา (เช่น Cycle 1)',
            'dispensed_date.required' => 'กรุณาระบุวันที่จ่ายยา/รับยา',
            'drug_name.required' => 'กรุณาระบุชื่อยาที่จ่าย',
        ]);

        $patient->medicationLogs()->create($validated);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'เพิ่มบันทึกการรับยา '.$validated['cycle_number'].' เรียบร้อยแล้ว');
    }

    public function destroyMedicationLog(PatientProfile $patient, PatientMedicationLog $log): RedirectResponse
    {
        abort_unless($log->patient_profile_id === $patient->id, 404);

        $log->delete();

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'ลบบันทึกการรับยาเรียบร้อยแล้ว');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $patients = $this->filteredQuery($request)
            ->withCount('medicationLogs')
            ->orderBy('hn')
            ->get();

        $filename = 'oncology_high_cost_patients_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($patients) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Thai text renders properly in Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'HN',
                'ชื่อ-นามสกุล',
                'เพศ',
                'อายุ (ปี)',
                'น้ำหนัก (kg)',
                'ส่วนสูง (cm)',
                'BSA (m2)',
                'สิทธิการรักษา',
                'เลขที่อนุมัติ OCPA/PA',
                'วันเริ่มอนุมัติ',
                'วันหมดอายุอนุมัติ',
                'การวินิจฉัย',
                'ICD-10',
                'ระยะโรค',
                'ยารักษามะเร็งมูลค่าสูงหลัก',
                'สูตรยา (Regimen)',
                'แพทย์เจ้าของไข้',
                'สถานะการรักษา',
                'จำนวนรอบที่บันทึก',
                'ประวัติแพ้ยา',
                'บันทึกทางคลินิก',
            ]);

            foreach ($patients as $p) {
                fputcsv($handle, [
                    $p->hn,
                    $p->full_name,
                    $p->gender_label,
                    $p->age ?? '',
                    $p->weight_kg ?? '',
                    $p->height_cm ?? '',
                    $p->bsa ?? '',
                    $p->rights_type,
                    $p->ocpa_pa_number ?? '',
                    optional($p->approval_start_date)->format('Y-m-d') ?? '',
                    optional($p->approval_expiry_date)->format('Y-m-d') ?? '',
                    $p->cancer_diagnosis,
                    $p->icd10_code ?? '',
                    $p->cancer_stage ?? '',
                    $p->primary_drug,
                    $p->regimen_protocol ?? '',
                    $p->attending_physician ?? '',
                    $p->status_label,
                    $p->medication_logs_count,
                    $p->allergy_history ?? '',
                    $p->clinical_notes ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredQuery(Request $request)
    {
        $query = PatientProfile::query();

        if ($search = trim((string) $request->input('q', ''))) {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('hn', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhere('primary_drug', 'like', $like)
                    ->orWhere('cancer_diagnosis', 'like', $like)
                    ->orWhere('ocpa_pa_number', 'like', $like)
                    ->orWhere('regimen_protocol', 'like', $like);
            });
        }

        if ($rights = $request->input('rights_type')) {
            $query->where('rights_type', $rights);
        }

        if ($status = $request->input('treatment_status')) {
            $query->where('treatment_status', $status);
        }

        if ($alert = $request->input('approval_alert')) {
            $today = now()->toDateString();
            $in30Days = now()->addDays(30)->toDateString();

            if ($alert === 'expired') {
                $query->whereNotNull('approval_expiry_date')
                    ->whereDate('approval_expiry_date', '<', $today);
            } elseif ($alert === 'expiring_soon') {
                $query->whereNotNull('approval_expiry_date')
                    ->whereDate('approval_expiry_date', '>=', $today)
                    ->whereDate('approval_expiry_date', '<=', $in30Days);
            }
        }

        return $query;
    }

    private function validatePatient(Request $request): array
    {
        return $request->validate([
            'hn' => ['required', 'string', 'max:50'],
            'cid_last4' => ['nullable', 'digits:4'],
            'prefix' => ['nullable', 'string', 'max:30'],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(array_keys(PatientProfile::GENDERS))],
            'weight_kg' => ['nullable', 'numeric', 'min:1', 'max:400'],
            'height_cm' => ['nullable', 'numeric', 'min:30', 'max:260'],
            'phone' => ['nullable', 'string', 'max:50'],
            'rights_type' => ['required', 'string', 'max:120'],
            'ocpa_pa_number' => ['nullable', 'string', 'max:120'],
            'approval_start_date' => ['nullable', 'date'],
            'approval_expiry_date' => ['nullable', 'date', 'after_or_equal:approval_start_date'],
            'cancer_diagnosis' => ['required', 'string', 'max:255'],
            'icd10_code' => ['nullable', 'string', 'max:20'],
            'cancer_stage' => ['nullable', 'string', 'max:60'],
            'primary_drug' => ['required', 'string', 'max:255'],
            'regimen_protocol' => ['nullable', 'string', 'max:255'],
            'attending_physician' => ['nullable', 'string', 'max:150'],
            'treatment_status' => ['required', Rule::in(array_keys(PatientProfile::TREATMENT_STATUSES))],
            'allergy_history' => ['nullable', 'string', 'max:2000'],
            'clinical_notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'hn.required' => 'กรุณาระบุเลข HN ผู้ป่วย',
            'cid_last4.digits' => 'เลขบัตรประชาชนอ้างอิงต้องเป็นตัวเลข 4 หลัก',
            'first_name.required' => 'กรุณาระบุชื่อผู้ป่วย',
            'last_name.required' => 'กรุณาระบุนามสกุลผู้ป่วย',
            'rights_type.required' => 'กรุณาเลือกสิทธิการรักษา',
            'cancer_diagnosis.required' => 'กรุณาระบุการวินิจฉัยโรคมะเร็ง',
            'primary_drug.required' => 'กรุณาระบุยารักษามะเร็งมูลค่าสูงหลัก',
            'approval_expiry_date.after_or_equal' => 'วันหมดอายุการอนุมัติต้องไม่น้อยกว่าวันที่เริ่มอนุมัติ',
        ]);
    }
}
