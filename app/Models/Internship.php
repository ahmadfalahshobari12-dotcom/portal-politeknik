<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Internship extends Model
{
    use HasFactory;

    public const WORK_MODE_ONSITE = 'onsite';

    public const WORK_MODE_HYBRID = 'hybrid';

    public const WORK_MODE_REMOTE = 'remote';

    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'partner_id',
        'title',
        'slug',
        'description',
        'requirements',
        'location',
        'work_mode',
        'duration',
        'deadline',
        'apply_url',
        'apply_email',
        'status',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where('status', self::STATUS_OPEN)
            ->whereHas('partner', function (Builder $query) {
                $query->where('is_active', true);
            });
    }

    public function scopeOfWorkMode(Builder $query, string $workMode): Builder
    {
        return $query->where('work_mode', $workMode);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereHas('partner', fn (Builder $query) => $query->where('is_active', true));
    }

    public function getWorkModeLabelAttribute(): string
    {
        return match ($this->work_mode) {
            self::WORK_MODE_ONSITE => 'On-site',
            self::WORK_MODE_HYBRID => 'Hybrid',
            self::WORK_MODE_REMOTE => 'Remote',
            default => (string) $this->work_mode,
        };
    }

    public function getIsOpenAttribute(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }
}
