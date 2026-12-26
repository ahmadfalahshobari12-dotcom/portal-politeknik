<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'degree',
        'description',
        'duration',
        'accreditation',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getDegreeLabelAttribute(): string
    {
        return match ($this->degree) {
            'D4' => 'D4 Sarjana Terapan',
            'D3' => 'D3 Ahli Madya',
            default => (string) $this->degree,
        };
    }

    public function getImageUrlAttribute(): ?string
    {
        return \App\Support\Media::url($this->image);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
