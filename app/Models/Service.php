<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name','category','description','is_active'];

    public function scopeActive($q) { return $q->where('is_active', true); }
}
