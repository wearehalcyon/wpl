<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WpUserMeta extends WpModel
{
    protected string $wpTable = 'usermeta';

    protected $primaryKey = 'umeta_id';

    protected $fillable = [
        'user_id',
        'meta_key',
        'meta_value',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(WpUser::class, 'user_id', 'ID');
    }
}
