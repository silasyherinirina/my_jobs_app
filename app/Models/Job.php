<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Job extends Model {
      use HasFactory, Notifiable;
     
     protected $table = 'job_listings';

     protected $guarded = [];

     // 👇 Cast expires_at to Carbon
    protected $casts = [
        'expires_at' => 'datetime',
    ];

     public function employer()
     {
          return $this->belongsTo(Employer::class);
     }

     public function category()
     {
     return $this->belongsTo(Category::class);
     }

     public function applications()
     {
     return $this->hasMany(Application::class);
     }
  
     }

     
