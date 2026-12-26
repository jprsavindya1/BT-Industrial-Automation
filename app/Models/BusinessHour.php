<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHour extends Model
{
    public const STATUS_STYLES = [
        'open' => 'Open (Green)',
        'closed' => 'Closed (Red)',
        'amber' => 'Custom / Limited (Amber)',
    ];

    protected $fillable = [
        'label',
        'hours_text',
        'status_style',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
