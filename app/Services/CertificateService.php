<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\TestRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    // ─── Main: Generate Certificate from approved TestRequest ─────────────────

    public function generate(TestRequest $testRequest): Certificate
    {
        $certificate = Certificate::create([
            'certificate_number' => Certificate::generateCertNumber(),
            'test_request_id'    => $testRequest->id,
            'user_id'            => $testRequest->user_id,
            'engineer_id'        => $testRequest->assigned_engineer_id,
            'admin_id'           => Auth::id(),
            'status'             => 'draft',
            'issued_at'          => now(),
            'expires_at'         => now()->addYear(),
            'metadata'           => [
                'test_name'     => $testRequest->test_name,
                'sample_id'     => $testRequest->sample_id,
                'results'       => $testRequest->engineer_results, // Yeh JSON field metadata mein save ho raha hai
                'parameters'    => $testRequest->test_parameters,
            ],
        ]);

        // Generate PDF and save path
        $pdfPath = $this->generatePDF($certificate);

        $certificate->update([
            'pdf_path' => $pdfPath,
            'status'   => 'issued',
        ]);

        return $certificate;
    }

    // ─── PDF generation using DomPDF ──────────────────────────────────────────

    public function generatePDF(Certificate $certificate): string
    {
        // 1. Database se saare relations mukammal aur gehre load karwayen
        $certificate->load(['user', 'engineer', 'admin', 'testRequest']);

        // 2. Windows aur DomPDF background thread compatibility ke liye text extraction layer
        // Hum metadata aur direct testRequest dono se json check nikal kar clean variable bna rahe hain
        $resultsField = $certificate->testRequest->engineer_results ?? $certificate->metadata['results'] ?? null;
        
        // 3. View ko load karte waqt explicit payload arrays pass kar rahe hain (DomPDF data freeze fix)
        $pdf = Pdf::loadView('admin.certificates.pdf', [
            'certificate'   => $certificate,
            'logo'          => $this->getLogoBase64(),
            'frozenResults' => $resultsField, // Yeh naya variable direct raw data freeze karega blade ke liye
        ])
        ->setPaper('A4', 'portrait')
        ->setOption('dpi', 150)
        ->setOption('isHtml5ParserEnabled', true);

        $folder   = 'certificates/' . now()->format('Y/m');
        $filename = "{$folder}/{$certificate->certificate_number}.pdf";

        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }

    // ─── Logo as base64 for PDF embedding ────────────────────────────────────

    private function getLogoBase64(): string
    {
        $path = public_path('images/logo.png');

        if (! file_exists($path)) {
            return '';
        }

        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);

        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}
