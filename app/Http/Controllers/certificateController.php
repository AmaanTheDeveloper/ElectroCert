<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\TestRequest;
use App\Models\User;
use App\Services\CertificateService; // Service already imported here
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use phpseclib3\File\ASN1\Maps\Certificate as MapsCertificate;

class CertificateController extends Controller
{
    // ====== FIXED: Added explicit CertificateService type-hinting for auto-dependency resolution ======
    public function __construct(private CertificateService $certService)
    {
        // 1. Login check sabhi functions par apply hoga
        $this->middleware(['auth']);

        // 2. Sirf 'show' aur 'download' ko chhor kar, baqi sab par admin check rahega
        $this->middleware('role:admin')->except(['show', 'download']);
    }

    // ─── List all certificates ─────────────────────────────────────────────────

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
            'total'   => Certificate::count(),
            'issued'  => Certificate::issued()->count(),
            'draft'   => Certificate::draft()->count(),
            'revoked' => Certificate::revoked()->count(),
        ];

        return view('admin.certificates.pdf', compact('certificates', 'stats'));
    }

    // ─── Admin approves → Certificate auto-generated ───────────────────────────

    public function approve(User $testRequest)
    {
        // Guard: engineer must have submitted result first
        abort_if($testRequest->engineer_result_status !== 'submitted', 403,
            'Engineer result has not been submitted yet.');

        // Guard: already approved?
        abort_if($testRequest->status === 'approved', 409,
            'This request has already been approved.');
        $certificate = $this->certService->generate($testRequest);

        $testRequest->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'admin_id'    => Auth::id(),
        ]);

        return redirect()
            ->route('show', $certificate)
            ->with('success', "Certificate {$certificate->certificate_number} generated successfully!");
    }

    // ─── View single certificate ───────────────────────────────────────────────

    public function show($id)
    {
        $certificate = Certificate::findOrFail($id);
        
        // Authorization Security Guard: Agar logged-in user admin nahi hai, aur uski id certificate ke user_id se match nahi karti, toh block karein
        if (auth()->user()->role !== 'admin' && $certificate->user_id !== auth()->id()) {
            abort(403, 'You are not authorized to view this certificate.');
        }
        
        // Agar logo variable view mein nahi ja raha toh yahan empty pass kar dein ya path bheinjein
        return view('admin.certificates.pdf', [
            'certificate' => $certificate,
            'logo'        => '' // Ya jo bhi logo ka data ho
        ]);
    }


    // ─── Download PDF ─────────────────────────────────────────────────────────

    public function download($id)
    {
        $certificate = Certificate::findOrFail($id);

        // Authorization Security Guard: User sirf apna hi data download kar sakega
        if (auth()->user()->role !== 'admin' && $certificate->user_id !== auth()->id()) {
            abort(403, 'You are not authorized to download this certificate.');
        }

        $path = $certificate->pdf_path;

        // Slashes ka masla theek karne ke liye standard path helper function
        $fullPath = storage_path('app/public/' . str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $path));

        // 1. Agar path cross-verify ho kar file physically mil jaye
        if (file_exists($fullPath)) {
            return response()->download($fullPath, "Certificate-{$certificate->certificate_number}.pdf", [
                'Content-Type' => 'application/pdf',
            ]);
        }

        // 2. Backup Check: Agar disk direct find kar sake
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path);
        }

        // 3. Agar bilkul na mile toh error bheinjein debug ke liye
        dd("The file was not found at the physical location. Checked path: " . $fullPath);
    }



    // ─── Revoke certificate ───────────────────────────────────────────────────

    public function revoke(Request $request, Certificate $certificate)
    {
        abort_if($certificate->isRevoked(), 409, 'The certificate is already revoked..');

        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $certificate->update([
            'status'  => 'revoked',
            'remarks' => $request->reason,
        ]);

        return back()->with('success', 'The certificate was revoked successfully..');
    }

    // ─── Regenerate PDF (if needed) ───────────────────────────────────────────

    public function regenerate(Certificate $certificate)
    {
        $path = $this->certService->generatePDF($certificate);
        $certificate->update(['pdf_path' => $path]);

        return back()->with('success', 'PDF regenerated Successfully.');
    }

    // ─── Send to User Dashboard / Sync ─────────────────────────────────────────
    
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

        // 3. User ko portal par notification ya success alert bheinjein english mein, lekin humne yahan success message ko concise rakha hai...
        return redirect()->back()->with('success', "Certificate {$certificate->certificate_number} Send to user dashboard successfully.");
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

        return redirect()->back()->with('success', 'The certificate and its PDF file have been permanently deleted from the database.');
    }
}
