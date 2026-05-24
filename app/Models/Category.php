<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // FIXED: Add fields to allow mass assignment safely
    protected $fillable = [
        'name',
        'slug'
    ];

    /**
     * Get the clubs belonging to this category.
     */
    public function clubs()
    {
        return $this->hasMany(Club::class);
    }
}