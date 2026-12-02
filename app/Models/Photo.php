<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['album_id', 'title', 'caption', 'path', 'sort_order'])]
class Photo extends Model
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Photo $photo): void {
            if (str_starts_with($photo->path, 'photos/')) {
                Storage::disk('public')->delete($photo->path);
            }
        });
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(PhotoLike::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PhotoComment::class)->latest();
    }

    public function likedBy(string $visitorId): bool
    {
        return $this->likes()->where('visitor_id', $visitorId)->exists();
    }

    public function url(): string
    {
        return self::urlFor($this->path);
    }

    public static function urlFor(string $path): string
    {
        return str_starts_with($path, 'photos/')
            ? Storage::disk('public')->url($path)
            : asset($path);
    }
}
