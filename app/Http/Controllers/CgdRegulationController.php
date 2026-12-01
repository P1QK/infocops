<?php

namespace App\Http\Controllers;

use App\Models\CgdRegulation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CgdRegulationController extends Controller
{
    public function index(Request $request): View
    {
        $query = CgdRegulation::query();

        if ($search = trim((string) $request->input('q', ''))) {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('document_number', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhere('related_drugs', 'like', $like)
                    ->orWhere('indication_code', 'like', $like)
                    ->orWhere('cancer_type', 'like', $like)
                    ->orWhere('summary', 'like', $like);
            });
        }

        if ($clinicalGroup = $request->input('clinical_group')) {
            $query->where('clinical_group', $clinicalGroup);
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($year = $request->input('year')) {
            $query->whereYear('issued_date', (int) $year);
        }

        $items = $query
            ->orderByRaw("CASE clinical_group WHEN 'Breast' THEN 1 WHEN 'Hematology' THEN 2 WHEN 'Oncology' THEN 3 WHEN 'General' THEN 4 ELSE 5 END")
            ->orderBy('related_drugs')
            ->orderBy('title')
            ->get();

        $groupOrder = array_keys(CgdRegulation::CLINICAL_GROUPS);
        $groupedRegulations = collect();
        foreach ($groupOrder as $groupKey) {
            $groupItems = $items->where('clinical_group', $groupKey)->values();
            if ($groupItems->isNotEmpty()) {
                $groupedRegulations->put($groupKey, $groupItems);
            }
        }

        // Catch any custom group values if added later
        $otherItems = $items->whereNotIn('clinical_group', $groupOrder)->values();
        if ($otherItems->isNotEmpty()) {
            $groupedRegulations->put('General', $groupedRegulations->get('General', collect())->merge($otherItems));
        }

        $groupCounts = CgdRegulation::selectRaw('clinical_group, count(*) as total')
            ->groupBy('clinical_group')
            ->pluck('total', 'clinical_group');

        $availableYears = CgdRegulation::whereNotNull('issued_date')
            ->pluck('issued_date')
            ->map(fn ($date) => $date->year)
            ->unique()
            ->sortDesc()
            ->values();

        $totalMatching = $items->count();

        return view('regulations.index', compact(
            'groupedRegulations',
            'groupCounts',
            'availableYears',
            'totalMatching'
        ));
    }

    public function create(): View
    {
        return view('regulations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'document_number' => ['required', 'string', 'max:120'],
            'clinical_group' => ['required', Rule::in(array_keys(CgdRegulation::CLINICAL_GROUPS))],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'cancer_type' => ['nullable', 'string', 'max:120'],
            'indication_code' => ['nullable', 'string', 'max:120'],
            'related_drugs' => ['nullable', 'string', 'max:1000'],
            'issued_date' => ['nullable', 'date'],
            'effective_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(CgdRegulation::STATUSES))],
            'summary' => ['nullable', 'string', 'max:5000'],
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'document_number.required' => 'กรุณาระบุเลขที่หนังสือกรมบัญชีกลาง (เช่น ว.1342 หรือ กค 0416.2/ว 1342)',
            'clinical_group.required' => 'กรุณาเลือกกลุ่มสาขา/โรค',
            'title.required' => 'กรุณาระบุชื่อเรื่อง/รายการเอกสาร',
            'pdf_file.required' => 'กรุณาแนบไฟล์เอกสาร PDF',
            'pdf_file.uploaded' => 'ไม่สามารถอัปโหลดไฟล์ PDF ได้ (ขนาดไฟล์อาจเกินขีดจำกัด PHP ของเซิร์ฟเวอร์: '.ini_get('upload_max_filesize').')',
            'pdf_file.mimes' => 'อนุญาตเฉพาะไฟล์นามสกุล .pdf เท่านั้น',
            'pdf_file.max' => 'ขนาดไฟล์ต้องไม่เกิน 20 MB',
        ]);

        $file = $request->file('pdf_file');
        $path = $file->store('regulations', 'public');

        $regulation = CgdRegulation::create([
            'document_number' => $validated['document_number'],
            'clinical_group' => $validated['clinical_group'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'cancer_type' => $validated['cancer_type'] ?? null,
            'indication_code' => $validated['indication_code'] ?? null,
            'related_drugs' => $validated['related_drugs'] ?? null,
            'issued_date' => $validated['issued_date'] ?? null,
            'effective_date' => $validated['effective_date'] ?? null,
            'status' => $validated['status'],
            'summary' => $validated['summary'] ?? null,
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()
            ->route('regulations.show', $regulation)
            ->with('success', 'บันทึกเอกสารระเบียบกรมบัญชีกลาง "'.$regulation->title.'" ('.$regulation->document_number.') เรียบร้อยแล้ว');
    }

    public function show(CgdRegulation $regulation): View
    {
        return view('regulations.show', compact('regulation'));
    }

    public function edit(CgdRegulation $regulation): View
    {
        return view('regulations.edit', compact('regulation'));
    }

    public function update(Request $request, CgdRegulation $regulation): RedirectResponse
    {
        $validated = $request->validate([
            'document_number' => ['required', 'string', 'max:120'],
            'clinical_group' => ['required', Rule::in(array_keys(CgdRegulation::CLINICAL_GROUPS))],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'cancer_type' => ['nullable', 'string', 'max:120'],
            'indication_code' => ['nullable', 'string', 'max:120'],
            'related_drugs' => ['nullable', 'string', 'max:1000'],
            'issued_date' => ['nullable', 'date'],
            'effective_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(CgdRegulation::STATUSES))],
            'summary' => ['nullable', 'string', 'max:5000'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'document_number.required' => 'กรุณาระบุเลขที่หนังสือกรมบัญชีกลาง',
            'clinical_group.required' => 'กรุณาเลือกกลุ่มสาขา/โรค',
            'title.required' => 'กรุณาระบุชื่อเรื่อง/รายการเอกสาร',
            'pdf_file.uploaded' => 'ไม่สามารถอัปโหลดไฟล์ PDF ได้ (ขนาดไฟล์อาจเกินขีดจำกัด PHP ของเซิร์ฟเวอร์: '.ini_get('upload_max_filesize').')',
            'pdf_file.mimes' => 'อนุญาตเฉพาะไฟล์นามสกุล .pdf เท่านั้น',
            'pdf_file.max' => 'ขนาดไฟล์ต้องไม่เกิน 20 MB',
        ]);

        $data = [
            'document_number' => $validated['document_number'],
            'clinical_group' => $validated['clinical_group'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'cancer_type' => $validated['cancer_type'] ?? null,
            'indication_code' => $validated['indication_code'] ?? null,
            'related_drugs' => $validated['related_drugs'] ?? null,
            'issued_date' => $validated['issued_date'] ?? null,
            'effective_date' => $validated['effective_date'] ?? null,
            'status' => $validated['status'],
            'summary' => $validated['summary'] ?? null,
        ];

        if ($request->hasFile('pdf_file')) {
            $oldPath = $regulation->file_path;
            $file = $request->file('pdf_file');
            $data['file_path'] = $file->store('regulations', 'public');
            $data['original_filename'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();

            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $regulation->update($data);

        return redirect()
            ->route('regulations.show', $regulation)
            ->with('success', 'อัปเดตข้อมูลเอกสารระเบียบกรมบัญชีกลางเรียบร้อยแล้ว');
    }

    public function destroy(CgdRegulation $regulation): RedirectResponse
    {
        $label = $regulation->title.' ('.$regulation->document_number.')';

        if ($regulation->file_path && Storage::disk('public')->exists($regulation->file_path)) {
            Storage::disk('public')->delete($regulation->file_path);
        }

        $regulation->delete();

        return redirect()
            ->route('regulations.index')
            ->with('success', 'ลบเอกสาร "'.$label.'" เรียบร้อยแล้ว');
    }

    public function viewPdf(CgdRegulation $regulation): BinaryFileResponse
    {
        abort_unless(Storage::disk('public')->exists($regulation->file_path), 404, 'ไม่พบไฟล์ PDF');

        $regulation->increment('view_count');

        $fullPath = Storage::disk('public')->path($regulation->file_path);

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.rawurlencode($regulation->safe_download_name).'"',
        ]);
    }

    public function download(CgdRegulation $regulation): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($regulation->file_path), 404, 'ไม่พบไฟล์ PDF');

        $regulation->increment('download_count');

        return Storage::disk('public')->download($regulation->file_path, $regulation->safe_download_name);
    }
}
