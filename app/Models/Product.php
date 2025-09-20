<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
  protected $fillable = [
        'name',  'category_id', 'description', 'price', 'quantity', 'image_path'
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    

    // Convenience accessor for image URL
    public function getImageUrlAttribute(): ?string
    { //
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
