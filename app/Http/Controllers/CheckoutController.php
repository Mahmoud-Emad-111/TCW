<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PricingPlan;
use App\Models\ShopCartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Brian2694\Toastr\Facades\Toastr; 
use App\Models\ShopProduct;

class CheckoutController extends Controller
{
    // دالة جديدة للتعامل مع "Enroll Now" من الدورات
    public function enrollCourse(Course $course)
    {
        session(['checkout_item' => $course, 'checkout_type' => 'programme']);
        return redirect()->route('pages.checkout.index', app()->getLocale());
    }

    // دالة جديدة للتعامل مع "Subscribe" من خطط الأسعار
    public function subscribePlan(PricingPlan $plan)
    {
        session(['checkout_item' => $plan, 'checkout_type' => 'subscription']);
        return redirect()->route('pages.checkout.index', app()->getLocale());
    }

    // الدالة الرئيسية لعرض صفحة الدفع
   public function index(Request $request)
{
    // Default values
    $items = collect();
    $subtotal = 0;
    $checkoutType = 'shop'; // Default to shop cart

    // Check for a single item (programme, subscription, or single product) in the session
    if ($request->session()->has('checkout_item')) {
        $item = $request->session()->get('checkout_item');
        $checkoutType = $request->session()->get('checkout_type');
        
        if ($checkoutType === 'programme') {
            $items = collect([(object)['product' => (object)['name' => $item->title, 'price' => $item->price, 'image_url' => $item->image_url]]]);
            $subtotal = $item->price;
        } elseif ($checkoutType === 'subscription') {
            $items = collect([(object)['product' => (object)['name' => $item->name . ' Plan', 'price' => $item->price, 'image_url' => asset('public/assets/img/subscription-icon.png')]]]);
            $subtotal = $item->price;
        } 
        // =======================================================
        // =========         أضف هذه الحالة الجديدة         =========
        // =======================================================
        elseif ($checkoutType === 'shop_single') {
            $items = collect([(object)['product' => (object)['name' => $item->name, 'price' => $item->price, 'image_url' => $item->image_url]]]);
            $subtotal = $item->price;
        }
        
    } else {
        // If no single item, fall back to the main shop cart
        $items = ShopCartItem::where('user_id', Auth::id())->with('product')->get();
        if ($items->isEmpty()) {
            return redirect()->route('pages.cart.index', app()->getLocale())->with('info', 'Your cart is empty.');
        }
        $subtotal = $items->sum(fn($cartItem) => $cartItem->product->price * $cartItem->quantity);
    }

    // Clear the session after use
    $request->session()->forget(['checkout_item', 'checkout_type']);

    $discount = 0;
    $total = $subtotal - $discount;

    return view('pages.checkout.index', compact('items', 'subtotal', 'discount', 'total', 'checkoutType'));
}
    
public function processPayment(Request $request)
{
    // ======== التحقق أولاً ========
    if (!Auth::check()) {
        // إذا كان المستخدم زائرًا، قم بتخزين بيانات السلة في الـ Session
        // ثم قم بتحويله إلى صفحة تسجيل الدخول
        // بعد تسجيل الدخول، يمكنك إعادة توجيهه لإكمال الدفع
        
        // مثال:
        // session(['redirect_after_login' => route('pages.checkout.index', app()->getLocale())]);
        
        // إرجاع خطأ أو تحويل إلى صفحة تسجيل الدخول
        // بما أن هذا طلب POST، فمن الأفضل إرجاع خطأ API
        return response()->json([
            'message' => 'Authentication required.',
            'redirect_url' => route('login', app()->getLocale()) // افترض أن لديك route اسمه 'login'
        ], 401); // 401 Unauthorized
    }
    // ============================

    // إذا وصل الكود إلى هنا، فهذا يعني أن المستخدم مسجل دخوله بالتأكيد
    $user = Auth::user();

    // ... (منطق معالجة الدفع) ...

    // الآن هذا السطر آمن ولن يسبب خطأ
$cartItems = ShopCartItem::where('user_id', auth()->id())
    ->whereHas('product') // <-- هذا هو السطر الأهم
    ->with('product') // تحميل المنتج مسبقًا لتحسين الأداء
    ->get();
    
    Toastr::success('Payment processed successfully!');
    return redirect()->route('pages.checkout.index', app()->getLocale())->with('payment_success', true);
}
    
        public function buyNow(ShopProduct $product)
    {
        // Store the single product and its type in the session
        session(['checkout_item' => $product, 'checkout_type' => 'shop_single']);
        
        return redirect()->route('pages.checkout.index', app()->getLocale());
    }


}