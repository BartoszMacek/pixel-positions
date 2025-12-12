<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emplyer extends Model
{
    /** @use HasFactory<\Database\Factories\EmplyerFactory> */
    use HasFactory;

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function jobs() {
        return $this->hasMany(Job::class);
    }
}
