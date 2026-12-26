<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'type',
        'excerpt',
        'body',
        'image',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(function (Builder $query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === self::TYPE_BERITA ? 'Berita' : 'Pengumuman';
    }

    public function getUrlAttribute(): string
    {
        return $this->type === self::TYPE_BERITA
            ? route('news.show', $this->slug)
            : route('announcements.show', $this->slug);
    }

    public function getDateLongAttribute(): string
    {
        return ($this->published_at ?? $this->created_at ?? now())
            ->copy()->locale('id')->translatedFormat('j F Y');
    }

    public function getDateShortAttribute(): string
    {
        return ($this->published_at ?? $this->created_at ?? now())
            ->copy()->locale('id')->translatedFormat('d M Y');
    }

    public function getDayAttribute(): string
    {
        return ($this->published_at ?? $this->created_at ?? now())->format('d');
    }

    public function getMonthAttribute(): string
    {
        return mb_strtoupper(($this->published_at ?? $this->created_at ?? now())
            ->copy()->locale('id')->translatedFormat('M'));
    }

    public function getImageUrlAttribute(): ?string
    {
        return \App\Support\Media::url($this->image);
    }
}
