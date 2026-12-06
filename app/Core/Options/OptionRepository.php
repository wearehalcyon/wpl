<?php

namespace App\Core\Options;

use App\Models\Concerns\HasWpMeta;
use App\Models\WpOption;
use Illuminate\Support\Facades\Schema;
use Throwable;

class OptionRepository
{
    /** @var array<string, mixed> */
    protected array $cache = [];

    protected bool $autoloaded = false;

    public function isTableReady(): bool
    {
        try {
            $table = (string) config('wp.table_prefix', 'wp_').'options';

            return Schema::hasTable($table);
        } catch (Throwable) {
            return false;
        }
    }

    public function preloadAutoloaded(): void
    {
        if ($this->autoloaded || ! $this->isTableReady()) {
            return;
        }

        try {
            $rows = WpOption::query()->where('autoload', 'yes')->get(['option_name', 'option_value']);
            foreach ($rows as $row) {
                $this->cache[$row->option_name] = HasWpMeta::decodeMetaValue($row->option_value);
            }
            $this->autoloaded = true;
        } catch (Throwable) {
            // Database not ready yet (e.g. during installation)
        }
    }

    public function get(string $name, mixed $default = false): mixed
    {
        $this->preloadAutoloaded();

        if (array_key_exists($name, $this->cache)) {
            return $this->cache[$name];
        }

        if (! $this->isTableReady()) {
            return $default;
        }

        try {
            $row = WpOption::query()->where('option_name', $name)->first();
            if (! $row) {
                return $default;
            }

            $value = HasWpMeta::decodeMetaValue($row->option_value);
            $this->cache[$name] = $value;

            return $value;
        } catch (Throwable) {
            return $default;
        }
    }

    public function update(string $name, mixed $value, string $autoload = 'yes'): bool
    {
        $encoded = HasWpMeta::encodeMetaValue($value);

        WpOption::query()->updateOrCreate(
            ['option_name' => $name],
            [
                'option_value' => $encoded,
                'autoload' => $autoload,
            ]
        );

        $this->cache[$name] = $value;

        return true;
    }

    public function add(string $name, mixed $value, string $autoload = 'yes'): bool
    {
        if (WpOption::query()->where('option_name', $name)->exists()) {
            return false;
        }

        return $this->update($name, $value, $autoload);
    }

    public function delete(string $name): bool
    {
        unset($this->cache[$name]);

        return WpOption::query()->where('option_name', $name)->delete() > 0;
    }

    public function flush(): void
    {
        $this->cache = [];
        $this->autoloaded = false;
    }
}
