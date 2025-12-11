<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
       use HasFactory;
        protected $fillable = [
            'name','email','phone','gender',
            'profile_image','additional_file',
            'is_merged','merged_into_id','custom_json'
        ];
        protected $casts = [
            'custom_json' => 'array',
            'is_merged' => 'boolean'
        ];

        public function emails(){ return $this->hasMany(ContactEmail::class); }
        public function phones(){ return $this->hasMany(ContactPhone::class); }
        public function customValues(){ return $this->hasMany(ContactCustomValue::class); }
        public function mergedInto(){ return $this->belongsTo(Contact::class,'merged_into_id'); }
}
