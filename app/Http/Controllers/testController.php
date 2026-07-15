<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\product;
use Illuminate\Http\Request;
use App\Models\SampleRequest; // Yeh line file ke top par add karen


class testController extends Controller
{
public function index()
{
    // Status mein 'Under Review' aur 'Pending' ke capital formats add kiye hain
    $activeTests = product::with(['engineer', 'testRequest']) 
        ->whereIn('status', ['pending', 'in_progress', 'under_review', 'Pending', 'In Progress', 'Under Review'])
        ->get();

    return view('admin.test-results.index', compact('activeTests'));
}

// Delete function to remove a product by its ID
public function delete($id)
{
    $product = product::find($id);

    if ($product) {
        $product->delete();
        return redirect()->route('admin.products.review')->with('success', 'Product deleted successfully.');
    } else {
        return redirect()->route('admin.products.review')->with('error', 'Product not found.');
    }


}

}
