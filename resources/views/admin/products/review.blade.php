@extends('admin.sidebar')
@section('adminContent')

<main class="content" id="mainContent">
<style>
    * { box-sizing: border-box; }

    .admin-wrapper {
        font-family: 'Segoe UI', Arial, sans-serif;
        padding: 24px;
        background-color: #f8f9fa;
        min-height: 100vh;
    }

    .card {
        max-width: 1400px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
        border: 1px solid #e0e0e0;
        overflow: hidden;
    }

    /* Card Header */
    .card-header {
        background-color: #ffffff;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #e9ecef;
    }

    .card-header h4 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 600;
        color: #343a40;
    }

    .badge-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffc107;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 20px;
        letter-spacing: 0.4px;
    }

    .card-body {
        padding: 24px;
    }

    /* Alerts */
    .alert {
        padding: 12px 18px;
        margin-bottom: 20px;
        border-radius: 6px;
        font-size: 0.88rem;
        font-weight: 500;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .alert-success {
        background-color: #d1e7dd;
        color: #0a3622;
        border-left: 4px solid #198754;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #58151c;
        border-left: 4px solid #dc3545;
    }

    .alert ul { margin: 0; padding-left: 18px; }

    /* ── Table wrapper with visible styled scrollbar ── */
    .table-wrapper {
        width: 100%;
        border-radius: 6px;
        border: 1px solid #dee2e6;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #ced4da #f1f3f5;
    }

    .table-wrapper::-webkit-scrollbar        { height: 7px; }
    .table-wrapper::-webkit-scrollbar-track  { background: #f1f3f5; border-radius: 0 0 6px 6px; }
    .table-wrapper::-webkit-scrollbar-thumb  { background-color: #ced4da; border-radius: 10px; border: 1px solid #f1f3f5; }
    .table-wrapper::-webkit-scrollbar-thumb:hover { background-color: #adb5bd; }

    /* ── Table: auto layout so columns size to content ── */
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
        table-layout: auto;     /* NO fixed — columns size to their content */
        white-space: nowrap;    /* prevents wrapping that causes squishing */
    }

    /* Allow only category cell to wrap */
    td.td-category { white-space: normal; min-width: 120px; }

    thead tr { background-color: #f1f3f5; }

    thead th {
        padding: 12px 16px;
        text-align: left;
        font-weight: 700;
        font-size: 0.76rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #495057;
        border-bottom: 2px solid #dee2e6;
        border-right: 1px solid #e9ecef;
    }

    thead th:last-child { border-right: none; }

    tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background-color 0.12s;
    }

    tbody tr:nth-child(even) { background-color: #f8f9fa; }
    tbody tr:nth-child(odd)  { background-color: #ffffff; }
    tbody tr:hover            { background-color: #eef3ff; }

    tbody td {
        padding: 11px 16px;
        color: #343a40;
        vertical-align: middle;
        border-right: 1px solid #e9ecef;
    }

    tbody td:last-child { border-right: none; }

    /* Specific column widths via th */
    th:nth-child(1) { width: 48px; text-align: center; }
    td:nth-child(1) { text-align: center; color: #6c757d; font-size: 0.82rem; }

    .product-id {
        font-weight: 700;
        color: #0d6efd;
        font-family: monospace;
        font-size: 0.85rem;
    }

    .product-name  { font-weight: 600; color: #212529; }
    .text-muted-sm { color: #6c757d; font-size: 0.82rem; }

    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.73rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    .status-pending  { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
    .status-approved { background: #d1e7dd; color: #0a3622; border: 1px solid #198754; }
    .status-rejected { background: #f8d7da; color: #58151c; border: 1px solid #dc3545; }
    .status-assigned { background: #cfe2ff; color: #084298; border: 1px solid #0d6efd; }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: opacity 0.15s, transform 0.1s;
    }

    .btn:hover  { opacity: 0.85; transform: translateY(-1px); }
    .btn:active { transform: translateY(0); }

    .btn-view   { background-color: #0dcaf0; color: #000; }
    .btn-assign { background-color: #0d6efd; color: #fff; }

    /* Assign form */
    .assign-form {
        display: flex;
        gap: 6px;
        align-items: center;
        margin: 0;
    }

    .engineer-select {
        padding: 6px 28px 6px 10px;   /* right padding leaves room for arrow */
        font-size: 0.82rem;
        border: 1px solid #ced4da;
        border-radius: 5px;
        background-color: #fff;
        color: #212529;
        height: 34px;
        min-width: 200px;
        width: auto;
        outline: none;
        cursor: pointer;
        /* Custom arrow so it never overlaps text */
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236c757d' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
    }

    .engineer-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 2px rgba(13,110,253,0.15);
    }

    /* Empty state */
    .empty-row td {
        padding: 48px;
        text-align: center;
        color: #6c757d;
        font-style: italic;
        background: #fafafa;
        white-space: normal;
    }

    .empty-icon { font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4; }
</style>

    <section class="panel active" id="section-dashboard" data-panel="dashboard">

        <div class="admin-wrapper">
            <div class="card">

                <!-- Card Header -->
                <div class="card-header">
                    <h4>&#128230; Pending Products Review</h4>
                    
                </div>

                <!-- Card Body -->
                <div class="card-body">

                    {{-- Success Alert --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            <span>&#10003; {{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Error Alert --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                  <!-- Table -->
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Submitted By</th>
                <th>Category</th>
                <th>Status</th>
                <th>Submitted At</th>
                <th>Document</th>
                <th>Assign Engineer</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $index => $product)
                <tr>
                    {{-- Serial --}}
                    <td>{{ $index + 1 }}</td>

                    {{-- Product ID --}}
                    <td><span class="product-id">{{ $product->product_id }}</span></td>

                    {{-- Product Name --}}
                    <td><span class="product-name">{{ $product->name }}</span></td>

                    {{-- Submitted By --}}
                    <td>{{ $product->user->name ?? 'Unknown User' }}</td>

                    {{-- Category (only cell allowed to wrap) --}}
                    <td class="td-category">{{ $product->category }}</td>

                    {{-- Status --}}
                    <td>
                        @if($product->status === 'approved')
                            <span class="status-badge status-approved">✓ Approved</span>
                        @elseif($product->status === 'rejected')
                            <span class="status-badge status-rejected">✗ Rejected</span>
                        @elseif($product->engineer_id)
                            <span class="status-badge status-assigned">📋 Assigned</span>
                        @else
                            <span class="status-badge status-pending">● Pending</span>
                        @endif
                    </td>



                    {{-- Submitted At --}}
                    <td>{{ $product->created_at->format('d M Y') }}</td>

                    {{-- Document --}}
                    <td>
                        @if($product->document_path)
                            <a href="{{ asset('storage/' . $product->document_path) }}"
                               target="_blank"
                               class="btn btn-view">
                                📄 View PDF
                            </a>
                        @else
                            <span class="text-muted-sm">No Document</span>
                        @endif
                    </td>

                    {{-- Assign Engineer --}}
                    <td>
                        <form action="{{ route('admin.products.assign_engineer', $product->id) }}"
                              method="POST"
                              class="assign-form">
                            @csrf
                            <select name="engineer_id" class="engineer-select" required>
                                <option value="">Select Engineer</option>
                                @foreach($engineers as $engineer)
                                    <option value="{{ $engineer->id }}"
                                        {{ $product->engineer_id == $engineer->id ? 'selected' : '' }}>
                                        {{ $engineer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if($product->engineer_id)
                                <button type="submit" class="btn btn-assign">Reassign</button>
                            @else
                                <button type="submit" class="btn btn-assign">Assign</button>
                            @endif
                        </form>
                    </td>
                    
                    <!-- {{-- Action --}} -->
                  <td>
    <!-- Delete Form -->
    <form action="{{ route('admin.products.review.delete', $product->id) }}" method="POST" onsubmit="return confirm('Kya aap sach mein ise delete karna chahte hain?');">
        @csrf
        @method('DELETE')
        <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">
            Delete
        </button>
    </form>
</td>



                </tr>
            @empty
                <tr class="empty-row">
                    <!-- Colspan ko 9 se barha kar 11 kar diya hai kyunki 2 naye columns hain -->
                    <td colspan="11">
                        <span class="empty-icon">📦</span>
                        No pending products available for review.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


                </div>{{-- end card-body --}}
            </div>{{-- end card --}}
        </div>{{-- end admin-wrapper --}}

    </section>
</main>

@endsection