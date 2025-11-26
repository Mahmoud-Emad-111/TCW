<?php
namespace App\Http\Controllers;
use App\Models\ShopProduct;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 8);
        $products = ShopProduct::where('is_active', true)->latest()->paginate($perPage);
        return view('pages.shop.index', compact('products'));
    }

    public function details(ShopProduct $product)
    {
        $product->load(['reviews' => function ($query) {
            $query->where('is_approved', true)->latest();
        }]);
        return view('pages.shop.details', ['product' => $product]);
    }

     public function storeReview(Request $request, ShopProduct $product)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'review' => 'required|string|max:5000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $product->reviews()->create([
            'user_name' => $request->user_name,
            'user_email' => $request->user_email,
            'review' => $request->review,
            'rating' => $request->rating,
            'is_approved' => false, // Reviews should be approved by an admin first
        ]);
        
        // Add a success message (e.g., using Toastr)
        // Toastr::success('Your review has been submitted and is awaiting approval.');
        return back();
    }
}