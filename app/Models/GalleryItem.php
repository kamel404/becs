<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryItem extends Model
{
    protected $fillable = [
        'image',
        'title',
        'caption',
        'order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'order'        => 'integer',
        'width'        => 'integer',
        'height'       => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (GalleryItem $item) {
            // New items go to the end of the list unless an order was given.
            if (! $item->exists && ! $item->order) {
                $item->order = (int) static::max('order') + 1;
            }

            if ($item->isDirty('image') || ! $item->width) {
                [$item->width, $item->height] = static::detectSize($item->image);
            }
        });

        // Remove the old file when an image is replaced, and the file when the item is deleted.
        static::updated(function (GalleryItem $item) {
            if ($item->wasChanged('image')) {
                Project::deleteStoredFile($item->getOriginal('image'));
            }
        });

        static::deleted(function (GalleryItem $item) {
            Project::deleteStoredFile($item->image);
        });
    }

    /** Width/height of an uploaded file, bundled asset or URL; [null, null] if it can't be read. */
    public static function detectSize(?string $path): array
    {
        if (blank($path)) {
            return [null, null];
        }

        $file = match (true) {
            (bool) preg_match('#^https?://#', $path) => $path,
            str_starts_with($path, '/')             => public_path(ltrim($path, '/')),
            default                                 => Storage::disk('public')->path($path),
        };

        $size = @getimagesize($file);

        return $size ? [$size[0], $size[1]] : [null, null];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return Project::imageUrl($this->image);
    }

    /** Width ÷ height, clamped so panoramas and tall shots don't break a row. 4:3 when unknown. */
    public function getRatioAttribute(): float
    {
        $ratio = ($this->width && $this->height) ? $this->width / $this->height : 4 / 3;

        return round(max(0.6, min(2.4, $ratio)), 4);
    }
}
