<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // If your table name is different
    // protected $table = 'students';  

    // If your primary key is different
    // protected $primaryKey = 'student_id';

    // Disable created_at and updated_at
    public $timestamps = false;


    // Allow mass assignment
    protected $fillable = ['name', 'email', 'age'];

    // Default attributes
    // protected $attributes = [
    //     'city' => 'goa',
    // ];

    // One-to-one relation
   public function contact()
{
    //  ye relation create ho raha hai student and student_contact 

    // 'student_id' (the foreign key on the contacts table)
    // → This tells Laravel: “Look inside the student_contacts table,

    //  the column student_id contains the reference to the student.”
    // 'id' (the local key on the students table)
// → This tells Laravel: “Match that student_id against the student’s id column.”
    
    return $this->hasOne(Contact::class, 'student_id', 'id');
    // return $this->hasOne(Contact::class);

}

public function post(){
    return $this->hasMany(Post::class);
}




}
