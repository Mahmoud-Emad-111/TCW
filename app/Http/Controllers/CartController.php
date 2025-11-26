<?php
namespace App\Http\Controllers;
use App\Models\ShopCartItem;
use App\Models\ShopProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\PricingPlan;


class CartController extends Controller
{
    public function index()
    {
        $cartItems = collect();
        if (Auth::check()) {
            $cartItems = ShopCartItem::where('user_id', Auth::id())
                ->with('product')
                ->get();
        }
        // Add logic for guest cart (session-based) if needed

        return view('pages.cart.index', compact('cartItems'));
    }

  public function add(Request $request, ShopProduct $product)
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to add items to your cart.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();

        // Check if the item already exists in the user's cart
        $cartItem = ShopCartItem::where('user_id', $userId)
                                ->where('shop_product_id', $product->id)
                                ->first();

        if ($cartItem) {
            // If it exists, update the quantity
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // If it doesn't exist, create a new cart item
            ShopCartItem::create([
                'user_id' => $userId,
                'shop_product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
        }

        Toastr::success('Product added to cart successfully!');
        
        // Redirect the user to the cart page
        return redirect()->route('pages.cart.index', app()->getLocale());
    }


     public function update(Request $request, ShopCartItem $item)
    {
        // Security check: ensure the item belongs to the logged-in user
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $item->update(['quantity' => $request->quantity]);
        
        // Return a JSON response for AJAX updates
        return response()->json(['success' => true, 'message' => 'Cart updated.']);
    }

    public function remove(ShopCartItem $item)
    {
        // Security check
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();
        
        Toastr::success('Item removed from cart.');
        return back();
    }
    public function subscribeAndCheckout(PricingPlan $plan)
    {
        // Here, you would typically add the subscription plan to a session or cart.
        // For simplicity, we will redirect directly to the checkout page.
        // In the future, you can pass the plan's info to the checkout.
        
        // Example: Add to a session
        session(['checkout_plan' => $plan]);

        return redirect()->route('pages.checkout.index', app()->getLocale());
    }
    
}