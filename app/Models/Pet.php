<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'user_id',
        'name', 
        'species',
        'breed',
        'age',
        'medical_notes'
    ];

    public function owner(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
