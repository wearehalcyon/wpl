<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WpTermTaxonomy extends WpModel
{
    protected string $wpTable = 'term_taxonomy';

    protected $primaryKey = 'term_taxonomy_id';

    protected $fillable = [
        'term_id',
        'taxonomy',
        'description',
        'parent',
        'count',
    ];

    public function term(): BelongsTo
    {
        return $this->belongsTo(WpTerm::class, 'term_id', 'term_id');
    }

    public function parentTaxonomy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent', 'term_taxonomy_id');
    }

    public function posts(): BelongsToMany
    {
        $prefix = (string) config('wp.table_prefix', 'wp_');

        return $this->belongsToMany(
            WpPost::class,
            $prefix.'term_relationships',
            'term_taxonomy_id',
            'object_id',
            'term_taxonomy_id',
            'ID'
        );
    }

    public function recount(): void
    {
        $this->count = $this->posts()->where('post_status', 'publish')->count();
        $this->save();
    }
}
