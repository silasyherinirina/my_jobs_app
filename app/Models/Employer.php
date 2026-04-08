<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsTo;


class Employer extends Model
{
   use HasFactory;
    protected $table = 'employers';

    protected $guarded = [];

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function user(): belongsTo
    {
          return $this->belongsTo(User::class);
    }
}
