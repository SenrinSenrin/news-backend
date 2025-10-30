<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsCategory extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'description',
        'image'
    ];

    /**
     * Relationship: A category has many news items
     */
    public function articles()
    {
        return $this->hasMany(NewsArticle::class, 'category_id');
    }
}
