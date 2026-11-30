<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Review;

class HerbController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $reviews = Review::latest()->get();

        return view('home', compact('products', 'reviews'));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'visitor_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Review::create([
            'visitor_name' => $request->visitor_name,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->to('/#review')->with('success', 'Thank you! Your review has been published.');
    }

    public function storeInquiry(Request $request)
    {
        $request->validate([
            'inquiry_type' => 'required|string|max:100',
            'full_name' => 'required|string|max:120',
            'email' => 'required|email|max:120',
            'message' => 'required|string|max:2000',
        ]);

        DB::table('inquiries')->insert([
            'inquiry_type' => $request->inquiry_type,
            'full_name' => $request->full_name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'country' => $request->country,
            'product_interest' => $request->product_interest,
            'message' => $request->message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->to('/#contact')->with('inquiry_success', 'Thank you! Your B2B / Partnership inquiry has been received by Maharani Karonese Herbs. Our export & partnership team will respond within 24 hours.');
    }
}
