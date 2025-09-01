<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
     protected $fillable = ['title', 'description', 'student_id'];

    //  reverse and inverse relation 
    public function student(){
        return $this->belongsTo(Student::class);
    }
}


