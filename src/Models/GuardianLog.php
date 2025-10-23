<?php

namespace SrDev93\LaravelGuardian\Models;

use Illuminate\Database\Eloquent\Model;

class GuardianLog extends Model
{
    protected $fillable = [
        'level', 'category', 'message'
    ];
}
