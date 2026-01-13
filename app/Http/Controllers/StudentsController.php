<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormAddRequest;
use App\Models\Students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentsController extends Controller
{
    //
    public function addData(){
        $student = new Students(); 
        $student->name = "Ali";
        $student->lastName = "Ahmadi";
        $student->score = 90;
        $student->save();
        return "added successfully";
        // DB::table("students")->insert([
        //     [
        //         "name"=> "Emran",
        //         "lastName"=> "Mohseni",
        //         "date-of-birth"=> "2000-09-25",
        //         "gender"=> "m",
        //         "age"=> 30
        //     ],
        //      [
        //         "name"=> "Mahsa",
        //         "lastName"=> "Rezaie",
        //         "date-of-birth"=> "2002-08-15",
        //         "gender"=> "f",
        //         "age"=> 18
        //      ],
        //      [
        //         "name"=> "Mahdi",
        //         "lastName"=> "Sultani",
        //         "date-of-birth"=> "2012-02-12",
        //         "gender"=> "m",
        //         "age"=> 25
        //      ],
        //      [
        //         "name"=> "Zianab",
        //         "lastName"=> "Taheri",
        //         "date-of-birth"=> "2009-05-19",
        //         "gender"=> "f",
        //         "age"=> 28
        //     ]
        //     ]);
        // return "data inserted successfully";
    }
    public function fetchStudents(Request $request){
        $students = Students::when($request->search, function($query) use($request){
            $query->whereAny([
                "name",
                "lastName",
                "score"
            ],'LIKE', '%'.$request->search.'%');
        })->paginate(15);
       return view('Student.home', compact('students'));
    }
    public function create(FormAddRequest $request){

        $student = new Students();
        $student->name =$request->name;
        $student->lastName =$request->lastname;
        $student->score =$request->score;
        $student->save();
        return redirect("student");
    }
    public function fetchData(){
        $allStudents = Students::all();
        return $allStudents;
    }
    public function update($id){
        $student = Students::findOrFail($id);
        return view('Student.update', compact('student'));
    }
    public function Edit(Request $request, $id){
        $student = Students::findOrFail($id);
        $student->name = $request->name;
        $student->lastName = $request->lastname;
        $student->score = $request->score;
        $student->update();
        return redirect("student");
    }
    //     DB::table("students")->where("score", "<", 20)->update([
    //         "lastName"=> "failure"
    //     ]);
    public function destroy(Request $request, $id){
        Students::findOrFail($id)->delete();
        return redirect("students");
    }
}
