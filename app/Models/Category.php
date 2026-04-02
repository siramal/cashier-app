<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $slug = Str::slug($category->name);
            $count = self::where('slug', 'LIKE', "{$slug}%")->count();

            $category->slug = $count ? "{$slug}-{$count}" : $slug;
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
