<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
class ShopController extends Controller
{
      public function index(Request $request)
    {
        $query = ShopProduct::query();
        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'published' ? 1 : 0);
        }
        $products = $query->latest()->paginate(8);
        return view('admin.components.settings._shop-content', compact('products'));
    }

  public function store(Request $request)
{
    // الخطوة 1: التحقق من الصحة يدويًا لتسجيل الأخطاء
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
              'discounted_price' => 'nullable|numeric|min:0|lt:price', // يجب أن يكون أقل من السعر الأصلي
        'type' => 'required|in:normal,special',
        'is_active' => 'required|in:1,0',
        'description' => 'nullable|string',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10000', // max:1000 تعني 1MB
        'sku' => 'nullable|string|max:255',
        'category' => 'nullable|string|max:255',
        'tags' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        // إذا فشل التحقق، سجل الأخطاء في ملف الـ log
        \Log::error('Shop Product Validation Failed!', $validator->errors()->toArray());
        
        // ثم أعد توجيه المستخدم مع رسالة خطأ واضحة
        Toastr::error('Please check the form for errors. See logs for details.');
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // الخطوة 2: استخدام try-catch لالتقاط أي أخطاء في قاعدة البيانات
    try {
        DB::beginTransaction(); // بدء Transaction لضمان سلامة البيانات

        $imagePath = $request->file('image')->store('shop_products', 'public');

        ShopProduct::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
            'price' => $request->price,
            'discounted_price' => $request->discounted_price, // <-- حفظ
        'type' => $request->type, // <-- حفظ
            'is_active' => $request->is_active,
            'description' => $request->description,
            'image' => $imagePath,
            'sku' => $request->sku,
            'category' => $request->category,
            'tags' => $request->tags,
        ]);

        DB::commit(); // تأكيد العملية إذا نجحت

        Toastr::success('Product created successfully!');
        return back();

    } catch (\Exception $e) {
        DB::rollBack(); // التراجع عن أي تغييرات في قاعدة البيانات عند حدوث خطأ

        // سجل رسالة الخطأ المفصلة في ملف الـ log
        \Log::error('An exception occurred while creating Shop Product: ' . $e->getMessage());
        
        // أظهر رسالة خطأ عامة للمستخدم
        Toastr::error('An error occurred. Please check the logs for details.');
        return back()->withInput();
    }
}
    
    public function edit(ShopProduct $product)
    {
        return response()->json($product);
    }


   public function update(Request $request, $id)
    {
        $product = ShopProduct::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_active' => 'required|in:1,0',
             'discounted_price' => 'nullable|numeric|min:0|lt:price',
        'type' => 'required|in:normal,special',
            // ... other validation rules
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('shop_products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $product->id,
            'price' => $request->price,
            'discounted_price' => $request->discounted_price, // <-- تحديث
        'type' => $request->type, // <-- تحديث
            'is_active' => $request->is_active,
            'description' => $request->description,
            'image' => $imagePath,
            'sku' => $request->sku,
            'category' => $request->category,
            'tags' => $request->tags,
        ]);

        Toastr::success('Product updated successfully!');
        return back();
    }

public function destroy($id) // تجاهل الـ language تمامًا
    {
        $product = ShopProduct::findOrFail($id);
        
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        
        Toastr::success('Product deleted successfully!');
        return back();
    }
}