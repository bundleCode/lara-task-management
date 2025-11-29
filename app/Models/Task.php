<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    //Mass Assignment
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'status', 'priority', 'due_date'];

    //attribute casting
    protected $casts = [
        'due_date' => 'date'
    ];

    //Relation with User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    //Relation with category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
