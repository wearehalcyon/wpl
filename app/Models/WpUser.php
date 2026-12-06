<?php

namespace App\Models;

use App\Models\Concerns\HasWpMeta;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class WpUser extends Authenticatable
{
    use HasWpMeta;
    use Notifiable;

    public $timestamps = false;

    protected $primaryKey = 'ID';

    protected $fillable = [
        'user_login',
        'user_pass',
        'user_nicename',
        'user_email',
        'user_url',
        'user_registered',
        'user_activation_key',
        'user_status',
        'display_name',
        'remember_token',
    ];

    protected $hidden = [
        'user_pass',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'user_registered' => 'datetime',
        ];
    }

    public function getTable(): string
    {
        return (string) config('wp.table_prefix', 'wp_').'users';
    }

    public function getAuthPasswordName(): string
    {
        return 'user_pass';
    }

    public function getAuthPassword(): string
    {
        return (string) $this->user_pass;
    }

    public function meta(): HasMany
    {
        return $this->hasMany(WpUserMeta::class, 'user_id', 'ID');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(WpPost::class, 'post_author', 'ID');
    }
}
