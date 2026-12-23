<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Partner extends Model
{
    public const TYPES = [
        'client'     => 'Client',
        'consultant' => 'Consultant',
    ];

    protected $fillable = [
        'type',
        'name',
        'logo',
        'website',
        'order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'order'        => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Partner $partner) {
            if (! $partner->order) {
                $partner->order = (int) static::where('type', $partner->type)->max('order') + 1;
            }
        });

        static::updated(function (Partner $partner) {
            if ($partner->wasChanged('logo')) {
                Project::deleteStoredFile($partner->getOriginal('logo'));
            }
        });

        static::deleted(function (Partner $partner) {
            Project::deleteStoredFile($partner->logo);
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('name');
    }

    public function getLogoUrlAttribute(): ?string
    {
        return Project::imageUrl($this->logo);
    }

    /** Up to two initials, used when there is no logo. */
    public function getInitialsAttribute(): string
    {
        $words = collect(preg_split('/[\s\-&\/]+/u', trim($this->name)))
            ->filter(fn ($w) => preg_match('/^\p{L}/u', $w))
            ->reject(fn ($w) => in_array(Str::lower($w), ['the', 'of', 'and', 'sal', 'sarl', 'llc', 'ltd', 'sa']));

        return Str::upper(
            $words->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->implode('')
            ?: Str::substr($this->name, 0, 2)
        );
    }

    public function getWebsiteUrlAttribute(): ?string
    {
        if (blank($this->website)) {
            return null;
        }

        return preg_match('#^https?://#i', $this->website) ? $this->website : 'https://' . $this->website;
    }
}
