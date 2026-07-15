@extends('admin.sidebar')

@section('adminContent')

<style>
    * { box-sizing: border-box; }

    .tr-wrapper {
        font-family: 'Segoe UI', Arial, sans-serif;
        padding: 24px;
        background-color: #f8f9fa;
        min-height: 100vh;
    }

    /* Page header */
    .tr-header {
        margin-bottom: 20px;
    }

    .tr-header h2 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 3px 0;
    }

    .tr-header p {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0;
    }

    /* Card */
    .tr-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }

    /* Table */
    .tr-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .tr-table thead tr {
        background-color: #f1f5f9;
        border-bottom: 2px solid #e2e8f0;
    }

    .tr-table thead th {
        padding: 12px 18px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        white-space: nowrap;
    }

    .tr-table thead th:last-child {
        text-align: right;
    }

    .tr-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s;
    }

    .tr-table tbody tr:last-child {
        border-bottom: none;
    }

    .tr-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .tr-table tbody td {
        padding: 14px 18px;
        vertical-align: middle;
        color: #334155;
    }

    .tr-table tbody td:last-child {
        text-align: right;
    }

    /* Sample ID */
    .sample-id {
        font-family: monospace;
        font-weight: 700;
        font-size: 0.85rem;
        color: #2563eb;
    }

    /* Product name */
    .product-name {
        font-weight: 600;
        color: #0f172a;
    }

    /* Progress badge */
    .badge-checked {
        display: inline-block;
        font-size: 0.75rem;
        font-family: monospace;
        font-weight: 600;
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 3px 10px;
        border-radius: 6px;
    }

    /* Status badges */
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-review  { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
    .status-other   { background: #dbeafe; color: #2563eb; border: 1px solid #bfdbfe; }
    .status-approved{ background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .status-rejected{ background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }

    /* Review button */
    .btn-review {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background-color: #ea580c;
        color: #fff;
        font-weight: 600;
        font-size: 0.78rem;
        padding: 7px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s;
    }

    .btn-review:hover { background-color: #c2410c; }

    /* Empty state */
    .tr-empty {
        padding: 48px;
        text-align: center;
        color: #64748b;
        font-size: 0.875rem;
    }

    /* ── Modal ── */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background-color: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(3px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 9999;
    }

    .modal-overlay.open { display: flex; }

    .modal-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        overflow: hidden;
        animation: modalIn 0.18s ease;
    }

    @keyframes modalIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .modal-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .modal-head h3 {
        margin: 0 0 3px 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
    }

    .modal-head .modal-subtitle {
        font-size: 0.78rem;
        font-family: monospace;
        font-weight: 600;
        color: #2563eb;
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.4rem;
        color: #94a3b8;
        cursor: pointer;
        line-height: 1;
        padding: 0;
        margin-left: 12px;
    }

    .modal-close:hover { color: #0f172a; }

    .modal-body {
        padding: 18px 20px;
    }

    /* Test result rows */
    .result-panel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .result-panel-head {
        display: flex;
        justify-content: space-between;
        padding: 9px 14px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
        background: #f1f5f9;
    }

    .result-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 14px;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .result-row:last-child { border-bottom: none; }

    .result-label { color: #334155; font-weight: 500; }

    .result-pass { color: #16a34a; font-family: monospace; font-weight: 700; font-size: 0.82rem; }
    .result-fail { color: #dc2626; font-family: monospace; font-weight: 700; font-size: 0.82rem; }

    /* Notes */
    .notes-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 7px;
    }

    .notes-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 0.82rem;
        color: #334155;
        font-style: italic;
        line-height: 1.55;
    }

    /* Modal footer */
    .modal-foot {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        padding: 14px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .btn-cancel {
        background: none;
        border: none;
        padding: 7px 14px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        border-radius: 6px;
        font-family: inherit;
    }

    .btn-cancel:hover { background: #e2e8f0; }

    .btn-reject {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fca5a5;
        padding: 7px 16px;
        border-radius: 6px;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.15s;
    }

    .btn-reject:hover { background: #fee2e2; }

    .btn-approve {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 7px 16px;
        border-radius: 6px;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.15s;
    }

    .btn-approve:hover { background: #1d4ed8; }
</style>

<div class="tr-wrapper">

    <!-- Page Header -->
    <div class="tr-header">
        <h2>&#128202; Test Results Monitor</h2>
        <p>Track and review engineering test workflows</p>
    </div>

   <!-- Table Card -->
<div class="tr-card">
    <table class="tr-table">
        <thead>
            <tr>
                <th>Sample ID</th>
                <th>Product Name</th>
                <th>Progress</th>
                <th>Status</th>
                <th>Lab Report Summary</th> <!-- Naya Column -->
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activeTests as $test)
                @php
                    // JSON data ko handle aur clean kar rahe hain taaki JavaScript break na ho
                    $hasReport = isset($test->testRequest) && $test->testRequest->engineer_results;
                    $resField = $hasReport ? $test->testRequest->engineer_results : null;
                    $results = is_string($resField) ? json_decode($resField, true) : $resField;
                    
                    // Frontend table par summary dikhane ke liye
                    $summaryText = $results['report_data']['summary'] ?? 'No report text available';
                    
                    // JavaScript modal mein bhejne ke liye safe string bana rahe hain
                    $jsonSafeString = $hasReport ? htmlspecialchars(json_encode($results), ENT_QUOTES, 'UTF-8') : '{}';
                @endphp
            <tr>
                <td><span class="sample-id">{{ $test->product_id ?? $test->id }}</span></td>

                <td><span class="product-name">{{ $test->name }}</span></td>

                <td><span class="badge-checked">Checked</span></td>

             <td>
    @if(in_array(strtolower($test->status), ['under_review', 'review', 'pending']))
        <span class="status-badge status-review">Under Review</span>
    @elseif(strtolower($test->status) === 'approved')
        <span class="status-badge status-approved">Approved</span>
    @elseif(strtolower($test->status) === 'rejected')
        <span class="status-badge status-rejected">Rejected</span>
    @else
        <span class="status-badge status-other">{{ ucfirst($test->status) }}</span>
    @endif
</td>


                {{-- Naya Column: Table par hi thodi summary dikhane ke liye --}}
                <td>
                    @if($hasReport)
                        <div style="font-size: 11px; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-align: left; color: #555;">
                            📝 {{ $summaryText }}
                        </div>
                    @else
                        <span style="font-size: 11px; color: #999;">Pending Testing</span>
                    @endif
                </td>

                <td>
                    <!-- Button ke onclick mein humne safe JSON string pass kar di hai -->
                 <button class="btn-review"
    onclick="openModal('{{ $test->product_id ?? $test->id }}', '{{ addslashes($test->name) }}', '{{ $jsonSafeString }}', '{{ $test->testRequest->id ?? 'null' }}')">
    📄 Review Results
</button>

                </td>
            </tr>
            @empty
            <tr>
                <!-- Colspan ko 5 se barha kar 6 kar diya hai -->
                <td colspan="6" class="tr-empty" style="text-align:center;">
                    📊 No active test queues available at this moment.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


</div>

<!-- ── Review Modal ── -->
<div id="reviewModal" class="modal-overlay" onclick="if(event.target===this) closeModal()">
    <div class="modal-box">

        <div class="modal-head">
            <div>
                <h3>Review Test Results</h3>
                <p class="modal-subtitle" id="modalProductName"></p>
            </div>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>

        <!-- Dynamic Data Is Div Ke Andar Load Hoga -->
        <div class="modal-body" id="dynamicModalBody">
            <!-- Data load hone par static placeholder yahan se gayab ho jayega -->
        </div>

<div class="modal-foot">
    <button class="btn-cancel" type="button" onclick="closeModal()">Cancel</button>
    
    <!-- Bagair form ke simple buttons, click par seedha JS function chalega -->
    <button type="button" class="btn-reject" onclick="submitFormAction('reject')">✗ Reject / Send Back</button>
    <button type="button" class="btn-approve" onclick="submitFormAction('approve')">✓ Approve &amp; Sign Off</button>
</div>


    </div>
</div>


<!-- Hidden Forms for Backend Actions -->
<form id="hiddenApproveForm" method="POST" style="display: none;">
    @csrf
</form>

<form id="hiddenRejectForm" method="POST" style="display: none;">
    @csrf
</form>


<script>
// Ek global variable taaki testRequestId poore script mein mile
let currentTestRequestId = null;

function openModal(id, name, jsonString = '{}', testRequestId = null) {
    // ID ko global variable mein save karlein
    currentTestRequestId = testRequestId;
    
    document.getElementById('modalProductName').innerText = name + ' (' + id + ')';
    
    let data = {};
    try {
        let decodedJson = jsonString.replace(/&quot;/g, '"').replace(/&#039;/g, "'");
        data = JSON.parse(decodedJson);
    } catch (e) {
        console.error("JSON parsing error: ", e);
    }

    let bodyContainer = document.getElementById('dynamicModalBody');
    let modalBodyHtml = '';

    if (data && data.report_data) {
        let report = data.report_data;
        let readings = report.results || [];
        let rowsHtml = '';
        
        if (readings.length > 0) {
            readings.forEach(row => {
                let isPass = String(row.status).toLowerCase() === 'pass';
                let statusClass = isPass ? 'result-pass' : 'result-fail';
                let statusText = isPass ? 'Pass' : 'Fail ⚠️';
                
                rowsHtml += `
                    <div class="result-row">
                        <span class="result-label" style="font-weight: 500;">${row.parameter_name || 'N/A'}</span>
                        <span class="${statusClass}">${row.measured_value || '0'} (Expected: ${row.expected_value || '0'}) &mdash; ${statusText}</span>
                    </div>
                `;
            });
        } else {
            rowsHtml = `<div class="result-row"><span class="result-label" style="color:#999;">No parameters recorded.</span></div>`;
        }

        modalBodyHtml = `
            <div class="notes-label" style="margin-top: 0;">Report Summary</div>
            <div class="notes-box" style="margin-bottom: 15px; font-style: normal; color: #333;">
                ${report.summary || 'No summary text available.'}
            </div>

            <div class="notes-label">Environment Conditions</div>
            <div class="notes-box" style="margin-bottom: 15px; font-style: normal; color: #555; background-color: #f1f3f5;">
                ${report.environment_conditions || 'N/A'}
            </div>

            <div class="result-panel" style="margin-bottom: 15px;">
                <div class="result-panel-head">
                    <span>Test Parameter (Measured vs Expected)</span>
                    <span>Result Status</span>
                </div>
                ${rowsHtml}
            </div>

            <div class="notes-label">Engineer Observations</div>
            <div class="notes-box">
                "${data.observations || 'No observations written by the engineer.'}"
            </div>
        `;
    } else {
        // english mein error message dikhayein agar report data nahi hai
        modalBodyHtml = `
            <div style="text-align: center; padding: 30px; color: #777;">
                ⚠️ This test request does not have any report data available yet. Please check back later or contact the lab engineer for more information.
            </div>
        `;
    }

    bodyContainer.innerHTML = modalBodyHtml;
    document.getElementById('reviewModal').classList.add('open');
}

// Naya dynamic submission function
function submitFormAction(actionType) {
    if (!currentTestRequestId || currentTestRequestId === 'null' || currentTestRequestId === '') {
        alert("Error: Test Request ID nahi mili!");
        return;
    }

    if (actionType === 'approve') {
        let form = document.getElementById('hiddenApproveForm');
        form.action = `/admin/test-requests/${currentTestRequestId}/approve`;
        form.submit();
    } else if (actionType === 'reject') {
        let form = document.getElementById('hiddenRejectForm');
        form.action = `/admin/test-reports/${currentTestRequestId}/request-revision`;
        form.submit();
    }
}

function closeModal() {
    document.getElementById('reviewModal').classList.remove('open');
    currentTestRequestId = null; // Reset variable
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});
</script>




@endsection