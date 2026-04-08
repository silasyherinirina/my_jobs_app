<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\belongsTo;

class application extends Model
{
    use HasFactory;
    protected $table = 'applications';

    protected $guarded = [];

    public function job(): belongsTo
{
    return $this->belongsTo(Job::class);
}

public function user(): belongsTo
{
    return $this->belongsTo(User::class);
}
}
