<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    public $timestamps = false;
    //  $table it will use to correct the table name 
      protected $table = 'student_contacts'; 
      protected $guarded=false;


      //  it will use to a inverse relation 
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
