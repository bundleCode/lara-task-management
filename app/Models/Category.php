<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    //Mass Assignment
    protected $fillable = ['name', 'slug', 'description'];

    //Relation with Tasks
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
