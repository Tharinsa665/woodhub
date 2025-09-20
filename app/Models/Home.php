<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    use HasFactory;

    protected $fillable = [
        'heading',
        'sub_heading',
        'btn_name',
        'image_link', // keep for backward compatibility
        'images', // new JSON field
        'more_info_link',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    /**
     * Accessor for backward compatibility
     */
    public function getImageLinkAttribute($value)
    {
        // If we have images in JSON, return the first one
        if (!empty($this->images) && is_array($this->images)) {
            return $this->images[0]['path'] ?? $value;
        }
        return $value;
    }

    /**
     * Get all image paths
     */
    public function getImagePathsAttribute()
    {
        if (!empty($this->images) && is_array($this->images)) {
            return array_column($this->images, 'path');
        }
        
        // For backward compatibility
        return $this->image_link ? [$this->image_link] : [];
    }
}