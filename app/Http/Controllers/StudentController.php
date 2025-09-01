<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Contact;


use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // one to one relation 
        // $students =Student::with('contact')->get();
// foreach ($students as $student) {
//     echo $student->name . " - " . $student->email . " - " 
//     . $student->contact->phone . " - " . $student->contact->city . "<br> <br>";
// }
        // return $students;

//  **************************************************************************************
        //  one to many

        //  doesntHave jisne ek bhi post share nahi kari ho 
        //  has jinke paas kam se kam 1 post hai

        // Students jinke paas 2 ya usse zyada posts hain
// $students = Student::has('posts', '>=', 2)->get();

        $user =Student::with('post')->get();
        return $user;

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $student =Student::create([
            'name'=>'Pushpendra kushwaha ',
            'email'=>'pushpendra12@gmail.com',
            'age'=>25,


        ]);
        //  contact model ka inside function hai 
        //  ye apan ko connection provide kar raha hai 

        $student->contact()->create([
            'phone'=>78945613,
            'address'=>'MG road',
            'city'=>'mumbai'



        ]);


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
