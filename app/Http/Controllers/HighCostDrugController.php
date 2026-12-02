<?php

namespace App\Http\Controllers;

use App\Models\CgdRegulation;
use App\Models\HighCostDrug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HighCostDrugController extends Controller
{
    public const PER_PAGE_OPTIONS = [
        '15' => '15 รายการ/หน้า',
        '25' => '25 รายการ/หน้า',
        '50' => '50 รายการ/หน้า',
        '100' => '100 รายการ/หน้า',
        'all' => 'แสดงทั้งหมด',
    ];

    public function index(Request $request): View
    {
        $query = HighCostDrug::query()->withCount('requests');

        if ($search = trim((string) $request->input('q', ''))) {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('drug_code', 'like', $like)
                    ->orWhere('generic_name', 'like', $like)
                    ->orWhere('trade_name', 'like', $like)
                    ->orWhere('w34_note', 'like', $like);
            });
        }

        if ($group = $request->input('clinical_group')) {
            $query->where('clinical_group', $group);
        }

        if ($request->filled('w34')) {
            $query->where('is_w34_listed', $request->input('w34') === '1');
        }

        $perPageInput = (string) $request->input('per_page', '15');
        if (! array_key_exists($perPageInput, self::PER_PAGE_OPTIONS)) {
            $perPageInput = '15';
        }

        $perPageCount = $perPageInput === 'all'
            ? max(1, (clone $query)->count())
            : (int) $perPageInput;

        $drugs = $query
            ->orderByDesc('is_active')
            ->orderBy('clinical_group')
            ->orderBy('generic_name')
            ->paginate($perPageCount)
            ->withQueryString();

        return view('high-cost-drugs.index', [
            'drugs' => $drugs,
            'perPage' => $perPageInput,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
        ]);
    }

    public function create(): View
    {
        return view('high-cost-drugs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDrug($request);

        HighCostDrug::create($validated);

        return redirect()
            ->route('high-cost-drugs.index')
            ->with('success', 'เพิ่มรายการยา "'.$validated['generic_name'].'" เรียบร้อยแล้ว');
    }

    public function edit(HighCostDrug $drug): View
    {
        return view('high-cost-drugs.edit', compact('drug'));
    }

    public function update(Request $request, HighCostDrug $drug): RedirectResponse
    {
        $validated = $this->validateDrug($request, $drug);

        $drug->update($validated);

        return redirect()
            ->route('high-cost-drugs.index')
            ->with('success', 'อัปเดตรายการยา "'.$drug->display_name.'" เรียบร้อยแล้ว');
    }

    public function destroy(HighCostDrug $drug): RedirectResponse
    {
        if ($drug->requests()->exists()) {
            return redirect()
                ->route('high-cost-drugs.index')
                ->with('error', 'ไม่สามารถลบยานี้ได้เนื่องจากมีใบคำขอใช้ยาอ้างอิงอยู่ กรุณาแก้ไขเป็น "ปิดใช้งาน" แทน');
        }

        $name = $drug->display_name;
        $drug->delete();

        return redirect()
            ->route('high-cost-drugs.index')
            ->with('success', 'ลบรายการยา "'.$name.'" เรียบร้อยแล้ว');
    }

    private function validateDrug(Request $request, ?HighCostDrug $drug = null): array
    {
        $data = $request->validate([
            'drug_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('high_cost_drugs', 'drug_code')->ignore($drug?->id),
            ],
            'generic_name' => ['required', 'string', 'max:150'],
            'trade_name' => ['nullable', 'string', 'max:150'],
            'strength_options' => ['nullable', 'string', 'max:255'],
            'clinical_group' => ['required', Rule::in(array_keys(CgdRegulation::CLINICAL_GROUPS))],
            'w34_note' => ['nullable', 'string', 'max:255'],
            'estimated_monthly_cost' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'max_approval_months' => ['required', 'integer', 'min:1', 'max:24'],
            'indication_header' => ['nullable', 'string', 'max:255'],
            'indication_criteria_text' => ['nullable', 'string', 'max:4000'],
            'default_cpg_ref' => ['nullable', 'string', 'max:255'],
        ], [
            'drug_code.required' => 'กรุณาระบุรหัสยา/รหัสแบบฟอร์ม',
            'drug_code.unique' => 'รหัสยานี้มีอยู่ในระบบแล้ว',
            'generic_name.required' => 'กรุณาระบุชื่อสามัญทางยา',
        ]);

        $criteriaLines = [];
        if (! empty($data['indication_criteria_text'])) {
            $lines = preg_split('/\r\n|\r|\n/', $data['indication_criteria_text']);
            $criteriaLines = array_values(array_filter(array_map('trim', $lines)));
        }

        return [
            'drug_code' => $data['drug_code'],
            'generic_name' => $data['generic_name'],
            'trade_name' => $data['trade_name'] ?? null,
            'strength_options' => $data['strength_options'] ?? null,
            'clinical_group' => $data['clinical_group'],
            'is_w34_listed' => $request->boolean('is_w34_listed'),
            'w34_note' => $data['w34_note'] ?? null,
            'estimated_monthly_cost' => $data['estimated_monthly_cost'] ?? null,
            'max_approval_months' => $data['max_approval_months'],
            'indication_header' => $data['indication_header'] ?? null,
            'indication_criteria' => $criteriaLines,
            'default_cpg_ref' => $data['default_cpg_ref'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
