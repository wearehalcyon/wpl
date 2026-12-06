<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WpPostMeta extends WpModel
{
    protected string $wpTable = 'postmeta';

    protected $primaryKey = 'meta_id';

    protected $fillable = [
        'post_id',
        'meta_key',
        'meta_value',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(WpPost::class, 'post_id', 'ID');
    }
}
