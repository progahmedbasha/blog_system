<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Support\Str;

class Book extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title', 'slug', 'link', 'meta_title', 'meta_description', 'meta_keywords'
    ];

    protected static function booted()
    {
        static::creating(function ($book) {
            if (empty($book->slug)) {
                $book->slug = Str::slug($book->title);
            }
        });
    }

    public function getCoverUrlAttribute()
    {
        return $this->getFirstMediaUrl('cover');
    }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('covers')->useDisk('public'); // مجموعة للصور
    }

    // دالة مساعدة للعرض
    public function getCoversUrlsAttribute()
    {
        return $this->getMedia('covers')->map(fn($media) => $media->getUrl());
    }
     public function getFirstCoverUrlAttribute()
    {
        return $this->getFirstMediaUrl('covers'); // ترجع أول صورة من collection 'covers'
    }
}
