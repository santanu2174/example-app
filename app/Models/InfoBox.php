<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfoBox extends Model
{
    protected $fillable = [
        'icon',
        'title',
        'description',
    ];
}
