<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasWpMeta
{
    abstract public function meta(): HasMany;

    public function getMeta(string $key = '', bool $single = true): mixed
    {
        if ($key === '') {
            $all = [];
            foreach ($this->meta()->get() as $row) {
                $all[$row->meta_key][] = self::decodeMetaValue($row->meta_value);
            }

            return $all;
        }

        $query = $this->meta()->where('meta_key', $key);

        if ($single) {
            $row = $query->first();

            return $row ? self::decodeMetaValue($row->meta_value) : null;
        }

        return $query->pluck('meta_value')
            ->map(fn ($value) => self::decodeMetaValue($value))
            ->all();
    }

    public function updateMeta(string $key, mixed $value): bool
    {
        $encoded = self::encodeMetaValue($value);
        $existing = $this->meta()->where('meta_key', $key)->first();

        if ($existing) {
            $existing->meta_value = $encoded;

            return $existing->save();
        }

        $this->meta()->create([
            'meta_key' => $key,
            'meta_value' => $encoded,
        ]);

        return true;
    }

    public function addMeta(string $key, mixed $value): mixed
    {
        return $this->meta()->create([
            'meta_key' => $key,
            'meta_value' => self::encodeMetaValue($value),
        ]);
    }

    public function deleteMeta(string $key, mixed $value = null): bool
    {
        $query = $this->meta()->where('meta_key', $key);

        if ($value !== null) {
            $query->where('meta_value', self::encodeMetaValue($value));
        }

        return $query->delete() > 0;
    }

    public static function encodeMetaValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value) || is_object($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        return (string) $value;
    }

    public static function decodeMetaValue(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        $trimmed = trim($value);
        if (
            (str_starts_with($trimmed, '{') && str_ends_with($trimmed, '}')) ||
            (str_starts_with($trimmed, '[') && str_ends_with($trimmed, ']'))
        ) {
            $decoded = json_decode($trimmed, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        if (preg_match('/^(a|O|s|i|d|b):/', $trimmed) || $trimmed === 'N;') {
            $unserialized = @unserialize($trimmed, ['allowed_classes' => false]);
            if ($unserialized !== false || $trimmed === 'b:0;') {
                return $unserialized;
            }
        }

        return $value;
    }
}
