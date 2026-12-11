<?php

namespace App\Http\Controllers;

use App\Models\CgdRegulation;
use App\Models\DownloadableForm;
use App\Models\PatientProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! $request->user()?->canAccessAllMenus()) {
            return redirect()->route('drug-requests.index');
        }
        $query = trim((string) $request->input('q', ''));
        $searchResults = null;

        if ($query !== '') {
            $like = '%'.$query.'%';

            $searchResults = [
                'regulations' => CgdRegulation::query()
                    ->where(function ($q) use ($like) {
                        $q->where('document_number', 'like', $like)
                            ->orWhere('title', 'like', $like)
                            ->orWhere('related_drugs', 'like', $like)
                            ->orWhere('indication_code', 'like', $like)
                            ->orWhere('clinical_group', 'like', $like)
                            ->orWhere('cancer_type', 'like', $like)
                            ->orWhere('summary', 'like', $like);
                    })
                    ->orderByDesc('issued_date')
                    ->limit(8)
                    ->get(),
                'patients' => PatientProfile::query()
                    ->where(function ($q) use ($like) {
                        $q->where('hn', 'like', $like)
                            ->orWhere('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like)
                            ->orWhere('primary_drug', 'like', $like)
                            ->orWhere('cancer_diagnosis', 'like', $like)
                            ->orWhere('ocpa_pa_number', 'like', $like);
                    })
                    ->orderByDesc('updated_at')
                    ->limit(8)
                    ->get(),
                'forms' => DownloadableForm::query()
                    ->where(function ($q) use ($like) {
                        $q->where('form_code', 'like', $like)
                            ->orWhere('title', 'like', $like)
                            ->orWhere('agency', 'like', $like)
                            ->orWhere('drug_group', 'like', $like)
                            ->orWhere('description', 'like', $like);
                    })
                    ->orderByDesc('is_featured')
                    ->orderByDesc('download_count')
                    ->limit(8)
                    ->get(),
            ];
        }

        $today = now()->startOfDay()->toDateString();
        $in30Days = now()->addDays(30)->endOfDay()->toDateString();

        $stats = [
            'regulations_total' => CgdRegulation::count(),
            'regulations_active' => CgdRegulation::where('status', 'active')->count(),
            'patients_total' => PatientProfile::count(),
            'patients_active' => PatientProfile::where('treatment_status', 'active')->count(),
            'approvals_attention' => PatientProfile::whereNotNull('approval_expiry_date')
                ->where('treatment_status', 'active')
                ->whereDate('approval_expiry_date', '<=', $in30Days)
                ->count(),
            'forms_total' => DownloadableForm::count(),
            'total_downloads' => (int) CgdRegulation::sum('download_count') + (int) DownloadableForm::sum('download_count'),
        ];

        $recentRegulations = CgdRegulation::orderByDesc('issued_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $attentionPatients = PatientProfile::whereNotNull('approval_expiry_date')
            ->whereIn('treatment_status', ['active', 'pending_approval'])
            ->whereDate('approval_expiry_date', '<=', $in30Days)
            ->orderBy('approval_expiry_date')
            ->limit(5)
            ->get();

        $featuredForms = DownloadableForm::orderByDesc('is_featured')
            ->orderByDesc('download_count')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('dashboard', compact(
            'query',
            'searchResults',
            'stats',
            'recentRegulations',
            'attentionPatients',
            'featuredForms',
            'today'
        ));
    }
}
