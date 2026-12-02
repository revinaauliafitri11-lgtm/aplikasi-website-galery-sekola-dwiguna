<?php

namespace App\Models;

use App\Enums\AlbumCategory;
use Database\Factories\AlbumFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'slug', 'category', 'description', 'cover_path', 'event_date', 'is_published', 'sort_order'])]
class Album extends Model
{
    /** @use HasFactory<AlbumFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'category' => AlbumCategory::class,
            'event_date' => 'date',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Album $album): void {
            if ($album->cover_path !== null && str_starts_with($album->cover_path, 'photos/')) {
                Storage::disk('public')->delete($album->cover_path);
            }
        });
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order')->orderBy('id');
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function coverUrl(): string
    {
        return $this->cover_path !== null
            ? Photo::urlFor($this->cover_path)
            : asset('images/samples/school-01.jpg');
    }

    public function formattedEventDate(): string
    {
        return $this->event_date?->translatedFormat('d F Y') ?? 'Tanpa tanggal';
    }
}
