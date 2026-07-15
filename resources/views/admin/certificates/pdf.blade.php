<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body {
    font-family: 'DejaVu Sans', sans-serif;
    font-size: 12px;
    color: #1a1a1a;
    padding: 40px;
  }

  /* Header */
  .header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 3px solid #E8741A;
    padding-bottom: 20px;
    margin-bottom: 24px;
  }
  .logo { max-height: 60px; }
  .cert-title {
    text-align: right;
  }
  .cert-title h1 {
    font-size: 22px;
    font-weight: bold;
    color: #E8741A;
    letter-spacing: 1px;
  }
  .cert-title p { color: #555; font-size: 11px; margin-top: 4px; }

  /* Cert Number Badge */
  .cert-number-bar {
    background: #FFF3E6;
    border: 1.5px solid #E8741A;
    border-radius: 6px;
    padding: 10px 16px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .cert-number-bar .label { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 1px; }
  .cert-number-bar .value { font-size: 16px; font-weight: bold; color: #E8741A; }

  /* Sections */
  .section { margin-bottom: 20px; }
  .section-title {
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #E8741A;
    border-bottom: 1px solid #FFDDB8;
    padding-bottom: 4px;
    margin-bottom: 10px;
  }

  /* Info grid */
  .info-grid {
    display: table;
    width: 100%;
  }
  .info-row {
    display: table-row;
  }
  .info-label {
    display: table-cell;
    width: 38%;
    color: #666;
    padding: 4px 0;
    font-size: 11px;
  }
  .info-value {
    display: table-cell;
    font-weight: bold;
    padding: 4px 0;
    font-size: 11px;
  }

  /* Results table */
  .results-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
  }
  .results-table th {
    background: #F7F7F7;
    border: 1px solid #E0E0E0;
    padding: 7px 10px;
    text-align: left;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #555;
  }
  .results-table td {
    border: 1px solid #E0E0E0;
    padding: 7px 10px;
    font-size: 11px;
  }
  .results-table tr:nth-child(even) td { background: #FAFAFA; }

  /* Status badge */
  .status-pass {
    background: #E6F4EA;
    color: #1E7E34;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: bold;
  }
  .status-fail {
    background: #FDECEA;
    color: #C0392B;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: bold;
  }

  /* Signatures */
  .sig-section {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #E0E0E0;
  }
  .sig-box { text-align: center; width: 30%; }
  .sig-line {
    border-bottom: 1.5px solid #333;
    margin-bottom: 6px;
    height: 30px;
  }
  .sig-label { font-size: 10px; color: #666; }
  .sig-name  { font-size: 11px; font-weight: bold; }
.digital-signature {
  /* Google/Windows safe handwritten fonts for joining handwriting */
  font-family: 'Edwardian Script ITC', 'Brush Script MT', 'Lucida Handwriting', cursive;
  font-size: 32px
  ; /* Font size thoda bada kiya kyunki script fonts chote dikhte hain */
  color: black;
  height: 35px;
  text-transform: lowercase; /* Jo bhi naam aaye, usko lowercase mein convert karenge taaki script font natural lage */
  line-height: 40px;
  font-weight: bold;
  display: inline-block;
  padding: 0 5px;
  letter-spacing: 0.5px;
  /* Dashed border ko remove kar diya taaki signature natural aur clean lage */
}


  /* Footer */
  .footer {
    margin-top: 30px;
    text-align: center;
    font-size: 9px;
    color: #999;
    border-top: 1px solid #EEE;
    padding-top: 12px;
  }

  /* Watermark for non-issued */
  .watermark {
    position: fixed;
    top: 35%;
    left: 15%;
    font-size: 80px;
    color: rgba(220,53,69,0.08);
    transform: rotate(-30deg);
    font-weight: bold;
    letter-spacing: 8px;
    text-transform: uppercase;
  }
</style>
</head>
<body>
@if(!isset($certificate) || ! $certificate)
  <div style="font-family: DejaVu Sans, sans-serif; padding: 40px;">
    No certificate provided.
  </div>
  @php
    return;
  @endphp
@endif

@if($certificate->status !== 'issued')
  <div class="watermark">{{ strtoupper($certificate->status) }}</div>
@endif

{{-- PHP JSON Parsing Data Logic (Fixed for background file creation) --}}
@php
    // Priority 1: Service controller se freeze hokar aya hua dynamic payload variable ($frozenResults)
    // Priority 2: Direct fresh database relationship ($certificate->testRequest->engineer_results)
    // Priority 3: Safe JSON fallback arrays metadata structure column table layer
    $resultsField = $frozenResults ?? $certificate->testRequest->engineer_results ?? $certificate->metadata['results'] ?? null;
    
    // JSON code check formatting convert layer safely into native arrays mapping
    $decodedData = is_string($resultsField) ? json_decode($resultsField, true) : $resultsField;
    
    // Main target properties fields extraction
    $testReadings = $decodedData['report_data']['results'] ?? [];
    $reportSummary = $decodedData['report_data']['summary'] ?? '';
    $observations = $decodedData['observations'] ?? '';
@endphp

{{-- Header --}}
<div class="header">
  <div>
    @if(isset($logo) && $logo)
      <img src="{{ $logo }}" class="logo" alt="Logo">
    @else
      <div style="font-size:18px; font-weight:bold; color:#E8741A;">LabSystem</div>
    @endif
    <div style="font-size:10px; color:#888; margin-top:4px;">
      Issued: {{ $certificate->issued_at?->format('d M Y') }}<br>
      Expires: {{ $certificate->expires_at?->format('d M Y') }}
    </div>
  </div>
  <div class="cert-title">
    <h1>Certificate of Analysis</h1>
    <p>Official Laboratory Report</p>
  </div>
</div>

{{-- Certificate Number --}}
<div class="cert-number-bar">
  <div>
    <div class="label">Certificate Number</div>
    <div class="value">{{ $certificate->certificate_number }}</div>
  </div>
  <div style="text-align:right">
    <div class="label">Status</div>
    <div class="value" style="color: {{ $certificate->status === 'issued' ? '#1E7E34' : '#C0392B' }}">
      {{ strtoupper($certificate->status) }}
    </div>
  </div>
</div>

{{-- Client Information --}}
<div class="section">
  <div class="section-title">Client Information</div>
  <div class="info-grid">
    <div class="info-row">
      <div class="info-label">Client Name</div>
      <div class="info-value">{{ $certificate->user->name ?? 'Unknown Client' }}</div>
    </div>
    <div class="info-row">
      <div class="info-label">Email</div>
      <div class="info-value">{{ $certificate->user->email ?? 'N/A' }}</div>
    </div>
    <div class="info-row">
      <div class="info-label">Sample ID</div>
      <div class="info-value">{{ $certificate->metadata['sample_id'] ?? 'N/A' }}</div>
    </div>
    <div class="info-row">
      <div class="info-label">Test Type</div>
      <div class="info-value">{{ $certificate->metadata['test_name'] ?? 'N/A' }}</div>
    </div>
  </div>
</div>

{{-- Test Results --}}
<div class="section">
  <div class="section-title">Test Results</div>
  <table class="results-table">
    <thead>
      <tr>
        <th>Parameter</th>
        <th>Result</th>
        <th>Unit</th>
        <th>Reference Range</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($testReadings as $result)
        @php
            $isPass = strtolower($result['status'] ?? '') === 'pass';
        @endphp
        <tr>
          <td>{{ $result['parameter_name'] ?? '-' }}</td>
          <td>{{ $result['measured_value'] ?? '-' }}</td>
          <td>{{ $result['unit'] ?? '-' }}</td>
          <td>{{ $result['expected_value'] ?? '-' }}</td>
          <td>
            @if($isPass)
              <span class="status-pass">PASS</span>
            @else
              <span class="status-fail">FAIL</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center; color:#999; padding: 10px;">No results available</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Summary / Observations Section --}}
@if($reportSummary || $observations)
<div class="section">
  <div class="section-title">Report Summary & Observations</div>
  @if($reportSummary)
    <p style="font-size:11px; color:#444; line-height:1.6; margin-bottom: 5px;"><strong>Summary:</strong> {{ $reportSummary }}</p>
  @endif
  @if($observations)
    <p style="font-size:11px; color:#444; line-height:1.6;"><strong>Observations:</strong> {{ $observations }}</p>
  @endif
</div>
@endif

{{-- Remarks (If explicit admin remarks exist) --}}
@if($certificate->remarks)
<div class="section">
  <div class="section-title">Remarks</div>
  <p style="font-size:11px; color:#444; line-height:1.6;">{{ $certificate->remarks }}</p>
</div>
@endif

{{-- Signatures --}}
<div class="sig-section">
  <!-- 1. Engineer Signature -->
  <div class="sig-box">
    <div>
      <span class="digital-signature">
        @php
            // Engineer ke naam se pehle 2 words nikal kar joining writing mein dikhane ka logic
            $engName = $certificate->engineer->name ?? 'TE';
            $engWords = explode(' ', trim($engName));
            $engInitials = (isset($engWords[0]) ? substr($engWords[0], 0, 1) : '') . (isset($engWords[1]) ? substr($engWords[1], 0, 1) : '');
            if(empty($engInitials)) { $engInitials = substr($engName, 0, 2); }
        @endphp
        {{ strtoupper($engInitials) }}
      </span>
    </div>
    <div class="sig-line" style="margin-top: 5px;"></div>
    <div class="sig-name">{{ $certificate->engineer->name ?? 'Testing Engineer' }}</div>
    <div class="sig-label">Testing Engineer</div>
  </div>

  <!-- 2. Admin Signature -->
  <div class="sig-box">
    <div>
      <span class="digital-signature">
        @php
            // Admin ke naam se pehle 2 words nikal kar joining writing mein dikhane ka logic
            $admName = $certificate->admin->name ?? 'AS';
            $admWords = explode(' ', trim($admName));
            $admInitials = (isset($admWords[0]) ? substr($admWords[0], 0, 1) : '') . (isset($admWords[1]) ? substr($admWords[1], 0, 1) : '');
            if(empty($admInitials)) { $admInitials = substr($admName, 0, 2); }
        @endphp
        {{ strtoupper($admInitials) }}
      </span>
    </div>
    <div class="sig-line" style="margin-top: 5px;"></div>
    <div class="sig-name">{{ $certificate->admin->name ?? 'Authorized Admin' }}</div>
    <div class="sig-label">Authorized Signatory</div>
  </div>

  <!-- 3. Issue Date -->
  <div class="sig-box">
    <div style="height: 35px; line-height: 35px; font-weight: bold; color: #1E7E34; font-size: 13px; letter-spacing: 1px;">
      VERIFIED ✓
    </div>
    <div class="sig-line" style="margin-top: 5px;"></div>
    <div class="sig-name">{{ now()->format('d M Y') }}</div>
    <div class="sig-label">Issue Date</div>
  </div>
</div>

{{-- Footer --}}
<div class="footer">
  This certificate is digitally issued and verifiable. Certificate No: {{ $certificate->certificate_number }} |
  Generated: {{ now()->format('d M Y, H:i') }} |
  This document is invalid if altered.
</div>

</body>

<script>
    // Agar URL mein ?print=true pass hua hai, toh page automatic PDF download screen khol dega
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('print') === 'true') {
        window.addEventListener('load', function() {
            window.print();
            // PDF save karne ke baad window khud hi close ho jayegi
            setTimeout(window.close, 1000); 
        });
    }
</script>

</html>
