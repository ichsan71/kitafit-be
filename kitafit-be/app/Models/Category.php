<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'type'];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function wawasans(): HasMany
    {
        return $this->hasMany(Wawasan::class);
    }
}
