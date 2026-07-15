
@extends('user.sidebar')
@section('userContent')




<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px; font-family: 'Segoe UI', system-ui, sans-serif;">
    
    <!-- Professional Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; border-bottom: 2px solid #f3f4f6; padding-bottom: 20px;">
        <div>
            <h1 style="font-size: 26px; font-weight: 700; color: #111827; margin: 0; letter-spacing: -0.5px;">Documents Repository</h1>
            <p style="font-size: 14px; color: #6b7280; margin: 4px 0 0 0;">Access, view and download your verified active structural & testing certificates.</p>
        </div>
        <div style="background-color: #f3f4f6; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; color: #374151;">
            Total Issued: {{ $myCertificates->total() }}
        </div>
    </div>

    <!-- Main Content Table Card -->
    <div style="width: 100%; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.06); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; color: #4b5563;">
            <thead style="background-color: #f9fafb; border-bottom: 1px solid #e5e7eb; font-size: 12px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.75px;">
                <tr>
                    <th style="padding: 16px 24px;">Certificate Number</th>
                    <th style="padding: 16px 24px;">Certified Expert / Engineer</th>
                    <th style="padding: 16px 24px;">Issued At</th>
                    <th style="padding: 16px 24px; width: 120px;">Status</th>
                    <th style="padding: 16px 24px; text-align: right; width: 280px;">Available Actions</th>
                </tr>
            </thead>
            <tbody style="background-color: #ffffff;">
                @forelse($myCertificates as $cert)
                    <tr style="border-bottom: 1px solid #f3f4f6; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='#ffffff'">
                        <td style="padding: 18px 24px; font-weight: 600; color: #111827; font-family: monospace; font-size: 15px;">
                            {{ $cert->certificate_number }}
                        </td>
                        <td style="padding: 18px 24px;">
                            <div style="font-weight: 500; color: #1f2937;">{{ $cert->engineer->name ?? 'Senior Technical Engineer' }}</div>
                            <div style="font-size: 12px; color: #9ca3af;">Verified Inspection Specialist</div>
                        </td>
                        <td style="padding: 18px 24px; color: #6b7280;">
                            {{ $cert->issued_at ? \Carbon\Carbon::parse($cert->issued_at)->format('M d, Y') : now()->format('M d, Y') }}
                        </td>
                        <td style="padding: 18px 24px;">
                            <span style="display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; text-transform: uppercase; background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
                                <span style="width: 6px; height: 6px; background-color: #10b981; border-radius: 50%; margin-right: 6px;"></span>
                                Active
                            </span>
                        </td>
                        <td style="padding: 18px 24px; text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 10px; justify-content: flex-end;">
                                <!-- View Live Document Link -->
                                <a href="{{ route('admin.certificates.show', $cert->id) }}" 
                                   target="_blank"
                                   style="color: #4b5563; border: 1px solid #d1d5db; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; background-color: #ffffff; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: all 0.2s;">
                                    View Document
                                </a>

                                <!-- Secure Direct Download PDF Button -->
                                <a href="{{ route('admin.certificates.show', $cert->id) }} ?print=true" 
                                  target="_blank" 
                                   style="background-color: blue; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: background-color 0.2s;">
                                    📥 Download PDF
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 60px 24px; text-align: center; color: #9ca3af;">
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                                <div style="font-size: 40px;">📂</div>
                                <div style="font-size: 16px; font-weight: 600; color: #374151;">No Certificates Released Yet</div>
                                <p style="font-size: 13px; color: #6b7280; max-width: 320px; margin: 0;">Once the administrator issues and releases your verified document, it will securely appear here for download.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Professional Pagination Footer Link -->
        @if($myCertificates->hasPages())
            <div style="padding: 16px 24px; background-color: #f9fafb; border-top: 1px solid #e5e7eb;">
                {!! $myCertificates->links() !!}
            </div>
        @endif
    </div>
</div>
@endsection