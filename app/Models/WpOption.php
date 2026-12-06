<?php

namespace App\Models;

class WpOption extends WpModel
{
    protected string $wpTable = 'options';

    protected $primaryKey = 'option_id';

    protected $fillable = [
        'option_name',
        'option_value',
        'autoload',
    ];
}
