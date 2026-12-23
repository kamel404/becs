<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Qualification extends Model
{
    /** Icons offered in the admin panel (Font Awesome classes used on the site). */
    public const ICONS = [
        'fas fa-certificate'       => 'Certificate',
        'fas fa-landmark'          => 'Government / Ministry',
        'fas fa-hard-hat'          => 'Contracting',
        'fas fa-drafting-compass'  => 'Engineering',
        'fas fa-building'          => 'Building',
        'fas fa-road'              => 'Roads & Infrastructure',
        'fas fa-id-card'           => 'Membership',
        'fas fa-file-signature'    => 'Registration',
        'fas fa-file-invoice'      => 'Tax / Finance',
        'fas fa-shield-alt'        => 'Safety / Quality',
        'fas fa-briefcase'         => 'Commerce',
    ];

    protected $fillable = [
        'title',
        'issuer',
        'description',
        'icon',
        'document',
        'order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'order'        => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Qualification $q) {
            if (! $q->order) {
                $q->order = (int) static::max('order') + 1;
            }
        });

        static::updated(function (Qualification $q) {
            if ($q->wasChanged('document')) {
                Project::deleteStoredFile($q->getOriginal('document'));
            }
        });

        static::deleted(function (Qualification $q) {
            Project::deleteStoredFile($q->document);
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('id');
    }

    public function getDocumentUrlAttribute(): ?string
    {
        return Project::imageUrl($this->document);
    }
}
