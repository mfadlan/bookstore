<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'isbn',
        'description', 'price', 'stock', 'cover_image',
        'publisher', 'year'
    ];

    public function category()  { return $this->belongsTo(Category::class); }
    public function carts()     { return $this->hasMany(Cart::class); }
    public function orderItems(){ return $this->hasMany(OrderItem::class); }
}