<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class WpTerm extends WpModel
{
    protected string $wpTable = 'terms';

    protected $primaryKey = 'term_id';

    protected $fillable = [
        'name',
        'slug',
        'term_group',
    ];

    public function taxonomies(): HasMany
    {
        return $this->hasMany(WpTermTaxonomy::class, 'term_id', 'term_id');
    }
}
