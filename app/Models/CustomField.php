<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomField extends Model
{
    protected $fillable = ['label','key','type','options','validation'];
    protected $casts = ['options'=>'array','validation'=>'array'];
    public function values(){ return $this->hasMany(ContactCustomValue::class); }
}
