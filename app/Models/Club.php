<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'user_id',
        'banner_image',
        'tags',
        'requires_approval',
        'is_accepting_members',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members()
    {
        // If your database column is spelled uniquely (e.g., 'club_id' or 'clu_id'), 
        // replace the second parameter string here to match your table column name exactly:
        return $this->hasMany(ClubMember::class, 'club_id');
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'club_members')->withPivot('role', 'status')->withTimestamps();
    }
}