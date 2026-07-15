@extends('admin.sidebar')

@section('adminContent')
<div style="padding: 24px; max-width: 1200px; margin: 0 auto; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    
    <!-- Title Header Segment -->
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 24px; font-weight: 700; color: #111827; margin: 0 0 8px 0; letter-spacing: -0.5px;">Certificates</h1>
        
        @if(isset($stats))
            <div style="display: flex; gap: 16px; font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">
                <div>Total: <span style="color: #1f2937; font-weight: 700;">{{ $stats['total'] ?? 0 }}</span></div>
                <div>Issued: <span style="color: #10b981; font-weight: 700;">{{ $stats['issued'] ?? 0 }}</span></div>
                <div>Draft: <span style="color: #f59e0b; font-weight: 700;">{{ $stats['draft'] ?? 0 }}</span></div>
                <div>Revoked: <span style="color: #ef4444; font-weight: 700;">{{ $stats['revoked'] ?? 0 }}</span></div>
            </div>
        @endif
    </div>

    <!-- Feedback Banner Notifications -->
    @if(session('success'))
        <div style="margin-bottom: 24px; padding: 16px; border-radius: 8px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <svg style="width: 16px; height: 16px; color: #059669; flex-shrink: 0;" xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <!-- Data Filtration Bar -->
    <form method="GET" action="{{ url()->current() }}" style="margin-bottom: 24px; background-color: #f9fafb; padding: 16px; border: 1px solid #e5e7eb; border-radius: 12px;">
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search certificate number or client..." style="flex: 1; min-width: 240px; border: 1px solid #d1d5db; border-radius: 8px; padding: 10px 14px; font-size: 14px; background-color: #ffffff; outline: none;" />
            
            <select name="status" style="width: 180px; border: 1px solid #d1d5db; border-radius: 8px; padding: 10px 14px; font-size: 14px; background-color: #ffffff; color: #374151; outline: none;">
                <option value="">All statuses</option>
                <option value="draft" @selected(request('status')==='draft')>Draft</option>
                <option value="issued" @selected(request('status')==='issued')>Issued</option>
                <option value="revoked" @selected(request('status')==='revoked')>Revoked</option>
            </select>
            
            <button type="submit" style="border: 1px solid #e8741a; border-radius: 8px; padding: 10px 24px; background-color: #e8741a; color: #ffffff; font-weight: 600; font-size: 14px; cursor: pointer; transition: background-color 0.2s;">
                Filter
            </button>
        </div>
    </form>

    <!-- Content Table Section -->
    <div style="width: 100%; overflow-x: auto; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; color: #4b5563;">
            <thead style="background-color: #f9fafb; border-bottom: 1px solid #e5e7eb; font-size: 11px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.5px;">
                <tr>
                    <th style="padding: 14px 16px; width: 60px;">#</th>
                    <th style="padding: 14px 16px;">Certificate No</th>
                    <th style="padding: 14px 16px;">Client Account</th>
                    <th style="padding: 14px 16px;">Assigned Engineer</th>
                    <th style="padding: 14px 16px; width: 120px;">Status</th>
                    <th style="padding: 14px 16px; width: 160px; text-align: center;">Actions</th>
                </tr>
            </thead>
          <tbody style="background-color: #ffffff;">
    @forelse($certificates ?? [] as $i => $certificate)
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 14px 16px; color: #9ca3af; font-family: monospace; font-size: 12px;">
                @if(method_exists($certificates, 'currentPage'))
                    {{ ($certificates->currentPage() - 1) * $certificates->perPage() + $i + 1 }}
                @else
                    {{ $i + 1 }}
                @endif
            </td>
            <td style="padding: 14px 16px; font-weight: 600; color: #111827;">{{ $certificate->certificate_number }}</td>
            <td style="padding: 14px 16px;">
                <div style="font-weight: 500; color: #1f2937;">{{ $certificate->user->name ?? '-' }}</div>
                <div style="font-size: 12px; color: #9ca3af;">{{ $certificate->user->email ?? '' }}</div>
            </td>
            <td style="padding: 14px 16px; font-weight: 500; color: #4b5563;">{{ $certificate->engineer->name ?? '-' }}</td>
            <td style="padding: 14px 16px;">
                @switch(strtolower($certificate->status ?? ''))
                    @case('issued')
                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; background-color: #ecfdf5; color: #047857; border: 1px solid #d1fae5;">Issued</span>
                        @break
                    @case('draft')
                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; background-color: #fffbeb; color: #b45309; border: 1px solid #fef3c7;">Draft</span>
                        @break
                    @case('revoked')
                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; background-color: #fef2f2; color: #b91c1c; border: 1px solid #fee2e2;">Revoked</span>
                        @break
                    @default
                        <span style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; background-color: #f3f4f6; color: #374151; border: 1px solid #e5e7eb;">{{ $certificate->status ?? 'Unknown' }}</span>
                @endswitch
            </td>
            
            <!-- ====== UPDATED ACTIONS COLUMN ====== -->
            <td style="padding: 14px 16px; text-align: center; white-space: nowrap; font-weight: 600;">
                <div style="display: inline-flex; align-items: center; gap: 8px;">
                    <!-- View Link -->
                    <a href="{{ route('admin.certificates.show', $certificate) }}" style="color: #e8741a; text-decoration: none;">View</a>
                    
                    <span style="color: #d1d5db; font-weight: normal;">|</span>
                    
                    <!-- Download PDF Button -->
                    <a href="{{ route('admin.certificates.show', $certificate->id) }}?print=true" 
                       target="_blank"
                       class="btn btn-download" 
                       style="background-color: #E8741A; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold; display: inline-block;">
                        📥 Download PDF
                    </a>

                    <!-- 1. Send To User Button -->
                    <form action="{{ route('admin.certificates.send', $certificate->id) }}" method="POST" style="display: inline; margin: 0;">
                        @csrf
                        <button type="submit" style="background-color: #16a34a; color: white; padding: 6px 12px; border-radius: 4px; border: none; font-size: 12px; font-weight: bold; cursor: pointer;">
                            📨 Send to User
                        </button>
                    </form>

                    <!-- 2. Delete Button -->
                    <form action="{{ route('admin.certificates.destroy', $certificate->id) }}" method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Kya aap sach mein yeh certificate delete karna chahte hain?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background-color: #dc3545; color: white; padding: 6px 12px; border-radius: 4px; border: none; font-size: 12px; font-weight: bold; cursor: pointer;">
                            🗑️ Delete
                        </button>
                    </form>
                </div>
            </td>
            <!-- ===================================== -->

        </tr>
    @empty
        <tr>
            <td colspan="6" style="padding: 40px; text-align: center; color: #9ca3af; font-weight: 500;">
                <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                    <svg style="width: 32px; height: 32px; color: #d1d5db;" xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                    <span>No certificates found matching criteria registers.</span>
                </div>
            </td>
        </tr>
    @endforelse
</tbody>

        </table>
    </div>

  <!-- Electrocet Micro Professional Pagination Framework -->
<!-- Electrocet Micro Professional Pagination Framework (Fixed Alignment Overlaps) -->
@if(isset($certificates) && $certificates->hasPages())
    <div style="font-family: 'Inter', system-ui, -apple-system, sans-serif; display: flex; align-items: center; justify-content: space-between; background: #ffffff; padding: 12px 20px; border: 1px solid #e2e8f0; border-radius: 8px; margin-top: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02); width: 100%; box-sizing: border-box;">
        
        <!-- Left Side: Result Info Counter Meta Texts -->
        <div style="font-size: 13px; color: #64748b; font-weight: 500;">
            Showing 
            <span style="font-weight: 600; color: #0f172a;">{{ $certificates->firstItem() }}</span> 
            to 
            <span style="font-weight: 600; color: #0f172a;">{{ $certificates->lastItem() }}</span> 
            of 
            <span style="font-weight: 600; color: #0f172a;">{{ $certificates->total() }}</span> 
            results
        </div>

        <!-- Right Side: Minimal Professional Control Links Row -->
        <div style="display: flex; align-items: center; gap: 4px;">
            
            <!-- 1. Previous Page Arrow Link Component -->
            @if ($certificates->onFirstPage())
                <span style="border-radius: 4px; padding: 6px 10px; font-size: 12px; font-weight: 600; border: 1px solid #f1f5f9; color: #cbd5e1; background: #f8fafc; cursor: not-allowed; display: inline-flex; align-items: center;">
                    &laquo; Prev
                </span>
            @else
                <a href="{{ $certificates->previousPageUrl() }}" style="border-radius: 4px; padding: 6px 10px; font-size: 12px; font-weight: 600; border: 1px solid #e2e8f0; color: #475569; background: #ffffff; text-decoration: none; display: inline-flex; align-items: center; transition: background 0.15s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                    &laquo; Prev
                </a>
            @endif

            <!-- 2. Dynamic Numeric Page Elements Mapping Loop -->
            @foreach ($certificates->getUrlRange(1, $certificates->lastPage()) as $page => $url)
                @if ($page == $certificates->currentPage())
                    <!-- Current Active Page Accent Frame -->
                    <span style="border-radius: 4px; padding: 6px 12px; font-size: 12px; font-weight: 700; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; border: 1px solid transparent; display: inline-flex; align-items: center; box-shadow: 0 1px 3px rgba(2, 132, 199, 0.15);">
                        {{ $page }}
                    </span>
                @else
                    <!-- Inactive Page Link Elements -->
                    <a href="{{ $url }}" style="border-radius: 4px; padding: 6px 12px; font-size: 12px; font-weight: 600; border: 1px solid #e2e8f0; color: #475569; background: #ffffff; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.15s;" onmouseover="this.style.backgroundColor='#f8fafc'; this.style.color='#0284c7';" onmouseout="this.style.backgroundColor='#ffffff'; this.style.color='#475569';">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            <!-- 3. Next Page Arrow Link Component -->
            @if ($certificates->hasMorePages())
                <a href="{{ $certificates->nextPageUrl() }}" style="border-radius: 4px; padding: 6px 10px; font-size: 12px; font-weight: 600; border: 1px solid #e2e8f0; color: #475569; background: #ffffff; text-decoration: none; display: inline-flex; align-items: center; transition: background 0.15s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                    Next &raquo;
                </a>
            @else
                <span style="border-radius: 4px; padding: 6px 10px; font-size: 12px; font-weight: 600; border: 1px solid #f1f5f9; color: #cbd5e1; background: #f8fafc; cursor: not-allowed; display: inline-flex; align-items: center;">
                    Next &raquo;
                </span>
            @endif

        </div>
    </div>
@endif


</div>
@endsection
