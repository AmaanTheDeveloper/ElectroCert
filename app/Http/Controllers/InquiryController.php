<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry; // Model ko import kiya

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        // 1. Data Validate karna
        $request->validate([
            'name' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string',
            'message' => 'required|string|min:10',
        ]);

        // 2. Data ko Database mein Insert karna
        Inquiry::create([
            'name' => $request->name,
            'organization' => $request->organization,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        // 3. User ko success message ke sath wapas bhejna
        return redirect()->back()->with('success', 'Inquiry submitted successfully. Our engineering team will review your request.');
    }
}