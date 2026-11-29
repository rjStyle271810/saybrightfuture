<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasPublicationSchedule;
use App\Traits\HasCustomFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    use HasFactory, HasPublicationSchedule, HasCustomFields, SoftDeletes;

    protected $fillable = [
        'author_id',
        'question',
        'answer',
        'category',
        'categories',
        'sort_order',
        'status',
        'is_trending',
        'published_at',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->publicationDue()->orderBy('sort_order', 'asc');
    }

    public function author()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = ['published_at' => 'datetime', 'is_trending' => 'boolean', 'categories' => 'array'];

    public function categoryNames(): array
    {
        return $this->categories ?: array_filter([$this->category]);
    }
}
