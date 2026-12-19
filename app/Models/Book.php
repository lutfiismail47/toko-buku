<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'slug', 'author', 'description',
        'price', 'stock', 'rating', 'cover', 'is_best_seller'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}