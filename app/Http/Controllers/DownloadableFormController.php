<?php

namespace App\Http\Controllers;

use App\Models\DownloadableForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadableFormController extends Controller
{
    public function index(Request $request): View
    {
        $query = DownloadableForm::query();

        if ($search = trim((string) $request->input('q', ''))) {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('form_code', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhere('drug_group', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        if ($agency = $request->input('agency')) {
            $query->where('agency', $agency);
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $forms = $query
            ->orderByDesc('is_featured')
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        $agencyCounts = DownloadableForm::selectRaw('agency, count(*) as total')
            ->groupBy('agency')
            ->pluck('total', 'agency');

        return view('forms.index', compact('forms', 'agencyCounts'));
    }

    public function create(): View
    {
        return view('forms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'form_code' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'agency' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:120'],
            'drug_group' => ['nullable', 'string', 'max:255'],
            'version' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_featured' => ['nullable', 'boolean'],
            'form_file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:20480'],
        ], [
            'title.required' => 'กรุณาระบุชื่อเอกสาร/แบบฟอร์ม',
            'agency.required' => 'กรุณาเลือกหน่วยงาน/สิทธิ',
            'category.required' => 'กรุณาเลือกประเภทเอกสาร',
            'form_file.required' => 'กรุณาแนบไฟล์เอกสาร',
            'form_file.uploaded' => 'ไม่สามารถอัปโหลดไฟล์ได้ (ขนาดไฟล์อาจเกินขีดจำกัด PHP ของเซิร์ฟเวอร์: '.ini_get('upload_max_filesize').')',
            'form_file.mimes' => 'อนุญาตเฉพาะไฟล์ PDF, Word (.doc, .docx) หรือ Excel (.xls, .xlsx) เท่านั้น',
            'form_file.max' => 'ขนาดไฟล์ต้องไม่เกิน 20 MB',
        ]);

        $file = $request->file('form_file');
        $path = $file->store('forms', 'public');

        DownloadableForm::create([
            'form_code' => $validated['form_code'] ?? null,
            'title' => $validated['title'],
            'agency' => $validated['agency'],
            'category' => $validated['category'],
            'drug_group' => $validated['drug_group'] ?? null,
            'version' => $validated['version'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'file_extension' => strtolower($file->getClientOriginalExtension()),
            'file_size' => $file->getSize(),
        ]);

        return redirect()
            ->route('forms.index')
            ->with('success', 'เพิ่มแบบฟอร์ม "'.$validated['title'].'" เรียบร้อยแล้ว');
    }

    public function edit(DownloadableForm $form): View
    {
        return view('forms.edit', compact('form'));
    }

    public function update(Request $request, DownloadableForm $form): RedirectResponse
    {
        $validated = $request->validate([
            'form_code' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'agency' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:120'],
            'drug_group' => ['nullable', 'string', 'max:255'],
            'version' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_featured' => ['nullable', 'boolean'],
            'form_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:20480'],
        ], [
            'title.required' => 'กรุณาระบุชื่อเอกสาร/แบบฟอร์ม',
            'form_file.uploaded' => 'ไม่สามารถอัปโหลดไฟล์ได้ (ขนาดไฟล์อาจเกินขีดจำกัด PHP ของเซิร์ฟเวอร์: '.ini_get('upload_max_filesize').')',
            'form_file.mimes' => 'อนุญาตเฉพาะไฟล์ PDF, Word (.doc, .docx) หรือ Excel (.xls, .xlsx) เท่านั้น',
            'form_file.max' => 'ขนาดไฟล์ต้องไม่เกิน 20 MB',
        ]);

        $data = [
            'form_code' => $validated['form_code'] ?? null,
            'title' => $validated['title'],
            'agency' => $validated['agency'],
            'category' => $validated['category'],
            'drug_group' => $validated['drug_group'] ?? null,
            'version' => $validated['version'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('form_file')) {
            $oldPath = $form->file_path;
            $file = $request->file('form_file');
            $data['file_path'] = $file->store('forms', 'public');
            $data['original_filename'] = $file->getClientOriginalName();
            $data['file_extension'] = strtolower($file->getClientOriginalExtension());
            $data['file_size'] = $file->getSize();

            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $form->update($data);

        return redirect()
            ->route('forms.index')
            ->with('success', 'อัปเดตแบบฟอร์ม "'.$form->title.'" เรียบร้อยแล้ว');
    }

    public function destroy(DownloadableForm $form): RedirectResponse
    {
        $title = $form->title;

        if ($form->file_path && Storage::disk('public')->exists($form->file_path)) {
            Storage::disk('public')->delete($form->file_path);
        }

        $form->delete();

        return redirect()
            ->route('forms.index')
            ->with('success', 'ลบแบบฟอร์ม "'.$title.'" เรียบร้อยแล้ว');
    }

    public function viewPdf(DownloadableForm $form): BinaryFileResponse
    {
        abort_unless($form->is_pdf && Storage::disk('public')->exists($form->file_path), 404, 'ไม่พบไฟล์ PDF');

        $fullPath = Storage::disk('public')->path($form->file_path);

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.rawurlencode($form->safe_download_name).'"',
        ]);
    }

    public function download(DownloadableForm $form): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($form->file_path), 404, 'ไม่พบไฟล์เอกสาร');

        $form->increment('download_count');

        return Storage::disk('public')->download($form->file_path, $form->safe_download_name);
    }
}
