<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    public const LEVEL_MIN = 1;

    public const LEVEL_MAX = 5;

    public const VEHICLE_TYPES = [
        'motorcycle',
        'car',
        'van',
        'truck',
        'bicycle',
    ];

    public const STATUSES = [
        'active',
        'inactive',
        'suspended',
    ];

    public const SORTABLE_COLUMNS = [
        'name',
        'registered_at',
        'created_at',
        'level',
    ];

    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'level',
        'vehicle_type',
        'vehicle_plate',
        'service_area',
        'status',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'registered_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Courier $courier): void {
            if ($courier->registered_at === null) {
                $courier->registered_at = now();
            }
        });
    }

    // Split search into words so "budi agung" matches "Budiono Hadi Agung"
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if ($search === null || trim($search) === '') {
            return $query;
        }

        $tokens = preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY);

        if ($tokens === false || $tokens === []) {
            return $query;
        }

        foreach ($tokens as $token) {
            $pattern = '%'.mb_strtolower($token).'%';
            $query->whereRaw('LOWER(name) LIKE ?', [$pattern]);
        }

        return $query;
    }

    public function scopeFilterByLevels(Builder $query, string|array|null $levels): Builder
    {
        if ($levels === null || $levels === '' || $levels === []) {
            return $query;
        }

        $rawValues = is_array($levels) ? $levels : explode(',', $levels);

        $validLevels = collect($rawValues)
            ->map(fn ($value) => trim((string) $value))
            ->filter(fn (string $value) => ctype_digit($value))
            ->map(fn (string $value) => (int) $value)
            ->filter(fn (int $level) => $level >= self::LEVEL_MIN && $level <= self::LEVEL_MAX)
            ->unique()
            ->values()
            ->all();

        if ($validLevels === []) {
            return $query;
        }

        return $query->whereIn('level', $validLevels);
    }

    public function scopeSortByOption(Builder $query, ?string $sortBy, ?string $direction = 'asc'): Builder
    {
        $column = in_array($sortBy, self::SORTABLE_COLUMNS, true) ? $sortBy : 'name';
        $dir = strtolower((string) $direction) === 'desc' ? 'desc' : 'asc';

        return $query->orderBy($column, $dir)->orderBy('id', 'asc');
    }
}
