<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Support\Str;

class Article extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    // Auto-generate slug
    protected static function booted()
    {
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    public function getImageUrlAttribute()
    {
        return $this->getFirstMediaUrl('images');
    }
      // إضافة دوال مساعدة
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')->useDisk('public'); // مجموعة للصور
    }
}
