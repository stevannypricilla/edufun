<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'summary',
        'content',
        'author_id',
        'date'
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
