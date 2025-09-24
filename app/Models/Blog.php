<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    // Allow mass assignment
    protected $fillable = [
        'title',
        'content',
        'image',
    ];

    /**
     * Accessor: Get full image path
     */
    public function getImageUrlAttribute()
    {
        return $this->image
            ? asset('uploads/' . $this->image)
            : asset('images/no-image.png'); // fallback if you want
    }
}
