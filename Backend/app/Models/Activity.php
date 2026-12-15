<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Activity extends Model
{
    use HasFactory;

    public const STATUS_NOT_VISITED = 'NOT_VISITED';

    public const STATUS_VISITED = 'VISITED';

    public const STATUSES = [
        self::STATUS_NOT_VISITED,
        self::STATUS_VISITED,
    ];

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'entity_id',
        'sales_id',
        'visit_date',
        'segment',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Activity $activity) {
            if (empty($activity->id)) {
                $activity->id = (string) Str::uuid();
            }
        });

        static::saving(function (Activity $activity): void {
            if (! $activity->exists || $activity->isDirty('sales_id')) {
                $activity->sales_name = User::query()
                    ->findOrFail($activity->sales_id)
                    ->name;
            }
        });
    }

    // Relasi ke Entity
    public function entity(): BelongsTo
    {
        return $this->belongsTo(
            Entity::class,
            'entity_id',
            'id'
        );
    }

    // Relasi ke User / Sales
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'sales_id',
            'id'
        );
    }

    // Filter berdasarkan segment
    public function scopeSegment(
        Builder $query,
        ?string $segment
    ): Builder {
        return $segment
            ? $query->where('segment', $segment)
            : $query;
    }

    // Filter berdasarkan status
    public function scopeStatus(
        Builder $query,
        ?string $status
    ): Builder {
        return $status
            ? $query->where('status', $status)
            : $query;
    }

    // Filter tanggal
    public function scopeBetweenDates(
        Builder $query,
        ?string $from,
        ?string $to
    ): Builder {
        return $query
            ->when(
                $from,
                fn ($q) => $q->whereDate('visit_date', '>=', $from)
            )
            ->when(
                $to,
                fn ($q) => $q->whereDate('visit_date', '<=', $to)
            );
    }

    // Pencarian nama Entity
    public function scopeSearchEntity(
        Builder $query,
        ?string $search
    ): Builder {
        return $search
            ? $query->whereHas('entity', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            : $query;
    }

    // Filter gabungan
    public function scopeFilter(
        Builder $query,
        array $filters
    ): Builder {
        return $query
            ->segment($filters['segment'] ?? null)
            ->status($filters['status'] ?? null)
            ->betweenDates(
                $filters['from'] ?? null,
                $filters['to'] ?? null
            )
            ->searchEntity($filters['search'] ?? null);
    }
}
