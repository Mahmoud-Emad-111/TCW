<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopCartItem extends Model {
    use HasFactory;
    protected $table = 'shop_cart_items';
    protected $fillable = ['user_id', 'shop_product_id', 'quantity'];

    public function product() {
        return $this->belongsTo(ShopProduct::class, 'shop_product_id');
    }
}