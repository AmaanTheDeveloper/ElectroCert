<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #1e293b; padding: 20px; }
        .header { border-bottom: 2px solid #0284c7; padding-bottom: 15px; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; color: #0f172a; }
        .meta-table { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        .meta-table td { padding: 8px; border: 1px solid #e2e8f0; font-size: 13px; }
        .section-title { font-size: 14px; font-weight: bold; color: #0284c7; text-transform: uppercase; margin-bottom: 8px; }
        .content-box { background: #f8fafc; padding: 15px; border-radius: 6px; font-size: 13px; line-height: 1.6; margin-bottom: 20px; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: white; }
        .pass { background-color: #16a34a; } .fail { background-color: #dc2626; }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">electrocet</div>
        <div style="font-size: 12px; color: #64748b; margin-top: 4px;">Laboratory Evaluation Technical Report</div>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Report Reference:</strong> #EL-{{ $id }}</td>
            <td><strong>Test Request ID:</strong> #{{ $request_id }}</td>
        </tr>
        <tr>
            <td><strong>Evaluation Date:</strong> {{ $date }}</td>
            <td><strong>Compliance Standard:</strong> {{ $reference }}</td>
        </tr>
    </table>

    <div class="section-title">Technical Summary Details</div>
    <div class="content-box">{{ $summary }}</div>

    <div class="section-title">Laboratory Observations & Remarks</div>
    <div class="content-box">{{ $observations }}</div>

    <div style="margin-top: 40px; text-align: right;">
        <span class="section-title" style="margin-right: 15px; vertical-align: middle;">Final Evaluation Result:</span>
        <span class="badge {{ strtolower($result) == 'pass' ? 'pass' : 'fail' }}">{{ $result }}</span>
    </div>

</body>
</html>
