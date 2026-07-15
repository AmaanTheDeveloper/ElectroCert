<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\TestReport;
use App\Models\TestRequest;
use App\Services\ActivityLogger;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function __construct(private readonly CertificateService $certService)
    {
        //
    }

    public function index(Request $request)
    {
        $certificates = Certificate::with(['user', 'engineer', 'testRequest'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $q->where('certificate_number', 'like', "%{$request->search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$request->search}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Certificate::count(),
            'issued' => Certificate::issued()->count(),
            'draft' => Certificate::draft()->count(),
            'revoked' => Certificate::revoked()->count(),
        ];

        return view('admin.certificates.index', compact('certificates', 'stats'));
    }

    public function approve(TestRequest $testRequest, ActivityLogger $activityLogger)
    {
        abort_if($testRequest->engineer_result_status !== 'submitted', 403, 'The engineer has not submitted the result yet.');
        abort_if($testRequest->status === 'approved', 409, 'This request has already been approved.');

        // Fixed: Saare data relations (product, user, engineer) ko PDF generation se pehle hi complete load karwa liya hai
        $testRequest->load(['report', 'assignment', 'product', 'user', 'engineer']);

        // Fresh dynamic relationships ke sath certificate create hoga taaki PDF kabhi khali na bane
        $certificate = $this->certService->generate($testRequest);

        $testRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
            'admin_id' => Auth::id(),
        ]);

        $testRequest->report?->update(['status' => 'approved']);
        $testRequest->assignment?->update(['status' => 'completed']);
        $testRequest->product?->update(['status' => 'Approved']);

        if ($testRequest->assigned_engineer_id) {
            $activityLogger->log(
                $testRequest->assigned_engineer_id,
                'Report Approved',
                "Admin approved {$testRequest->test_name_or_product} and generated a certificate."
            );
        }

        // Direct show page par redirect karne ke bajaye listing index par bheinjein taaki user direct download kar sake
        return redirect()
            ->route('admin.certificates.index')
            ->with('success', "Certificate {$certificate->certificate_number} generated successfully and the data has been safely frozen!");
    }

    public function requestRevision(Request $request, TestReport $report, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $report->load(['testRequest.assignment', 'testRequest.product']);

        $report->update(['status' => 'revision_required']);

        $report->testRequest->update([
            'status' => 'revision_required',
            'engineer_result_status' => 'draft',
            'admin_id' => Auth::id(),
        ]);

        $report->testRequest->assignment?->update(['status' => 'revision_required']);
        $report->testRequest->product?->update(['status' => 'Revision Required']);

        $activityLogger->log(
            $report->engineer_id,
            'Revision Received',
            "Admin requested revision for {$report->testRequest->test_name_or_product}: {$validated['reason']}"
        );

        return back()->with('success', 'Revision request sent to engineer.');
    }

    public function rejectReport(Request $request, TestReport $report, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $report->load(['testRequest.assignment', 'testRequest.product']);

        $report->update(['status' => 'rejected']);

        $report->testRequest->update([
            'status' => 'rejected',
            'admin_id' => Auth::id(),
        ]);

        $report->testRequest->assignment?->update(['status' => 'completed']);
        $report->testRequest->product?->update(['status' => 'Rejected']);

        $activityLogger->log(
            $report->engineer_id,
            'Report Rejected',
            "Admin rejected report for {$report->testRequest->test_name_or_product}: {$validated['reason']}"
        );

        return back()->with('success', 'Report rejected.');
    }

    public function show(Certificate $certificate)
    {
        $certificate->load(['user', 'engineer', 'admin', 'testRequest']);

        return view('admin.certificates.pdf', compact('certificate'));
    }

    public function download(Certificate $certificate)
    {
        $path = $certificate->pdf_path;

        // Windows aur Linux dono ke slashes ka system handle karne ke liye clean path setup
        $cleanPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
        
        // 1. Primary: storage/app/public/ direct check
        $fullPath = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . $cleanPath);

        // 2. Fallback: storage/app/ direct check
        $backupPath = storage_path('app' . DIRECTORY_SEPARATOR . $cleanPath);

        if (file_exists($fullPath)) {
            return response()->download($fullPath, "{$certificate->certificate_number}.pdf", [
                'Content-Type' => 'application/pdf',
            ]);
        }

        if (file_exists($backupPath)) {
            return response()->download($backupPath, "{$certificate->certificate_number}.pdf", [
                'Content-Type' => 'application/pdf',
            ]);
        }

        // Agar disk system file stream read kar sake
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path);
        }

        return redirect()->back()->with('error', 'Physical PDF file not found on the server. Please contact support.');
    }

    public function revoke(Request $request, Certificate $certificate)
    {
        abort_if($certificate->isRevoked(), 409, 'This certificate has already been revoked.');

        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $certificate->update([
            'status' => 'revoked',
            'remarks' => $request->reason,
        ]);

        return back()->with('success', 'Certificate has been revoked successfully.');
    }

    public function regenerate(Certificate $certificate)
    {
        // Fixed: Regenerate par purani khali file ko data load karke automatic overwrite kar dega
        $certificate->load(['user', 'engineer', 'admin', 'testRequest']);
        $path = $this->certService->generatePDF($certificate);
        $certificate->update(['pdf_path' => $path]);

        return back()->with('success', 'PDF completely refreshed with new table records!');
    }

      public function sendToUser($id)
    {
        $certificate = Certificate::findOrFail($id);

        // 1. Guard check: Status 'issued' hona chahiye
        if (strtolower($certificate->status) !== 'issued') {
            return redirect()->back()->with('error', 'Only certificates with the "Issued" status can be sent to the user.');
        }

        // 2. Database Action: Hum column bana chuke hain, isliye direct update chalega
        $certificate->update([
            'is_sent_to_user' => true
        ]);

        // 3. User ko portal par notification ya success alert bheinjein
        return redirect()->back()->with('success', "Certificate {$certificate->certificate_number} sent to the user's dashboard successfully.");
    }


    // ─── Delete certificate ───────────────────────────────────────────────────
    
    public function destroy($id)
    {
        $certificate = Certificate::findOrFail($id);
        $path = $certificate->pdf_path;

        // 1. Server se Physical PDF file delete karna (Memory khali karne ke liye)
        if ($path) {
            // Storage direct path ya check helper standard form
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            } else {
                $fullPath = storage_path('app/public/' . str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $path));
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }

        // 2. Database se Row permanent delete karna
        $certificate->delete();

        return redirect()->back()->with('success', 'Certificate and its PDF file have been permanently deleted from the database.');
    }
}
