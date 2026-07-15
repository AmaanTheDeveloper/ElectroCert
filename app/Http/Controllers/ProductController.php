<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\TestRequest;
use App\Models\TestReport;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProductController extends Controller
{
    
    //  User profile products data listing grid with pagination
     
    public function index()
    {
        // Login user ka product dikhana ek page par 10 products pagination standard ke sath
        $products = Product::where('user_id', auth()->id())->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    
    //   Show new compliance item registration container form
     
    public function create()
    {
        return view('products.create');
    }

    /**
     * Capture and store fresh product assets data inside DB rows
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'model_number' => 'required|string',
            'manufacturer' => 'required|string',
            'document' => 'nullable|mimes:pdf|max:10000',
        ]);

        // Unique ID generate karna matching ElectroCert formatting structure
        $uniqueId = 'EC-2026-' . strtoupper(Str::random(4));
        
        $product = new Product();
        $product->product_id = $uniqueId;
        $product->user_id = auth()->id(); 
        $product->name = $request->name;
        $product->category = $request->category;
        $product->model_number = $request->model_number;
        $product->manufacturer = $request->manufacturer;
        $product->status = 'Pending';

        if ($request->hasFile('document')) {
            $product->document_path = $request->file('document')->store('documents', 'public');
        }
        
        $product->save();

        // Redirect product index overview page with flash alert context
        return redirect()->route('products.index')->with('success', 'Product has been submitted.! ID: ' . $uniqueId);
    }

    
//   ENGINEER SECTION: GENERATE TECHNICAL REPORTS METHODS
     

    
    //  Step A: Render evaluation entry template layout view for active laboratory workers
     
    public function createReport($id)
    {
        $testRequest = TestRequest::where('id', $id)->firstOrFail();
        return view('engineer.re', compact('testRequest'));
    }

    
    //   Step B: Compile inputs data parameters into JSON string and store into phpMyAdmin
     
    public function storeReport(Request $request, $id)
    {
        $request->validate([
            'summary_title' => 'required|string|max:255',
            'observations'  => 'required|string',
            'result_status' => 'required|in:pass,fail',
        ]);

        $testRequest = TestRequest::findOrFail($id);

        // Map data objects matching the precise column definitions layout schema
        $reportDataArray = [
            'summary'            => $request->input('summary_title'),
            'standard_reference' => 'IEC-61010 Compliance Electrical Validation Standard'
        ];

        // Create fresh execution log inside test_reports table rows data
        TestReport::create([
            'test_request_id' => $testRequest->id,
            'engineer_id'     => auth()->id() ?? 3, // Fallback profile map configuration
            'report_data'     => json_encode($reportDataArray),
            'observations'    => $request->input('observations'),
            'result_status'   => $request->input('result_status'),
            'status'          => 'pending', // Waiting for administration validation checkout
            'submitted_at'    => Carbon::now()
        ]);

        // Shift pipeline tracking automation stage status parameter
        $testRequest->update([
            'status' => 'qa_review'
        ]);

        return redirect()->route('engineer.report.create')->with('success', 'Laboratory test metrics successfully uploaded to administrative review.');
    }

    
    //   CLIENT SECTION: LIVE COMPILER AND DOWNLOAD REVENUE PDF
     

    
    //  Generate and Force Download Legal Test Report PDF Document
     
    public function downloadReport($id)
    {
        // User authentication verification mapping context layout
        $report = TestReport::where('id', $id)
            ->whereHas('testRequest', function ($query) {
                $query->where('user_id', auth()->id());
            })->firstOrFail();

        // Database JSON text values parsing array decoding block
        $jsonData = is_string($report->report_data) ? json_decode($report->report_data, true) : $report->report_data;
        
        $data = [
            'id'            => $report->id,
            'request_id'    => $report->test_request_id,
            'summary'       => $jsonData['summary'] ?? 'N/A',
            'reference'     => $jsonData['standard_reference'] ?? 'IEC Standard',
            'observations'  => $report->observations,
            'result'        => strtoupper($report->result_status),
            'date'          => $report->created_at ? $report->created_at->format('Y-m-d H:i') : Carbon::now()->format('Y-m-d')
        ];

        // Loading standard print layout file targeting view assets frame
        $pdf = Pdf::loadView('user.pdf_template', $data);
        
        // File force download response stream execution
        return $pdf->download('electrocet-report-TR-' . $report->test_request_id . '.pdf');
    }
}
