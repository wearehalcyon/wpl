<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class WpModel extends Model
{
    public $timestamps = false;

    protected string $wpTable = '';

    public function getTable(): string
    {
        $prefix = (string) config('wp.table_prefix', 'wp_');

        return $prefix.$this->wpTable;
    }
}
