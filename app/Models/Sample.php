<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Sample extends Model
{
    use HasFactory;
    protected $fillable=['fist_name','last_name','email','number','password'];

    
    //adding mutators
    public function setFirstNameAttribute($value){
        $this->attributes['first_name'] = ucwords($value);
    }

    //adding accessors
    public function getFullNameAttribute($value){
        return $this->attributes['first_name'].' '.$this->attributes['last_name'];
    }
}
