<?php

namespace App\Models;

use App\Models\Concerns\HasWpMeta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class WpPost extends WpModel
{
    use HasWpMeta;

    protected string $wpTable = 'posts';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'post_author',
        'post_date',
        'post_date_gmt',
        'post_content',
        'post_title',
        'post_excerpt',
        'post_status',
        'comment_status',
        'ping_status',
        'post_password',
        'post_name',
        'to_ping',
        'pinged',
        'post_modified',
        'post_modified_gmt',
        'post_content_filtered',
        'post_parent',
        'guid',
        'menu_order',
        'post_type',
        'post_mime_type',
        'comment_count',
    ];

    protected function casts(): array
    {
        return [
            'post_date' => 'datetime',
            'post_date_gmt' => 'datetime',
            'post_modified' => 'datetime',
            'post_modified_gmt' => 'datetime',
            'post_author' => 'integer',
            'post_parent' => 'integer',
            'menu_order' => 'integer',
            'comment_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(WpUser::class, 'post_author', 'ID');
    }

    public function meta(): HasMany
    {
        return $this->hasMany(WpPostMeta::class, 'post_id', 'ID');
    }

    public function taxonomies(): BelongsToMany
    {
        $prefix = (string) config('wp.table_prefix', 'wp_');

        return $this->belongsToMany(
            WpTermTaxonomy::class,
            $prefix.'term_relationships',
            'object_id',
            'term_taxonomy_id',
            'ID',
            'term_taxonomy_id'
        )->withPivot('term_order');
    }

    public function categories(): BelongsToMany
    {
        return $this->taxonomies()->where('taxonomy', 'category')->with('term');
    }

    public function tags(): BelongsToMany
    {
        return $this->taxonomies()->where('taxonomy', 'post_tag')->with('term');
    }

    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where('post_type', $type);
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('post_status', $status);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('post_status', 'publish');
    }

    public function getFilteredTitleAttribute(): string
    {
        return (string) apply_filters('the_title', (string) $this->post_title, $this->ID);
    }

    public function getFilteredContentAttribute(): string
    {
        return (string) apply_filters('the_content', (string) $this->post_content);
    }

    public function getExcerptTextAttribute(): string
    {
        $raw = $this->post_excerpt ?: Str::limit(strip_tags((string) $this->post_content), 180);

        return (string) apply_filters('the_excerpt', $raw);
    }

    public function getPermalinkAttribute(): string
    {
        if ($this->post_type === 'attachment') {
            return $this->guid ?: url('/');
        }

        if ($this->post_name) {
            return url('/'.$this->post_name);
        }

        return url('/?p='.$this->ID);
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('post_name', $slug)
            ->when($ignoreId !== null, fn (Builder $q) => $q->where('ID', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
