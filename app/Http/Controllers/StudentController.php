<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentFormRequest;
use App\Models\Student;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{

    public function editStudent(Student $student){
        
         return view('student.editStudent',compact('student'));
    }

    public function viewStudent(Student $student){
            // dd($student); 

            return view('student.viewStudent',compact('student'));
    }

    public function create()
    {

        return view('student.create');
    }


    public function show(){

        $students =  Student::orderByDesc('id')->cursorPaginate(5);

         $students =  Student::orderByDesc('id')->paginate(10);
        // return $students;

        return view('student.show',compact('students'));

    }

    public function store(StudentFormRequest $request)
    {
        //    Log::info($request);
        try {

            $valdatedData = $request->validated();
            Log::info($valdatedData);

            //check for email exists

            $retreivedEmail = Student::withoutTrashed()->where('email', $valdatedData['email'])->first();

            Log::info('emailFromDataBase', ["email" => $retreivedEmail]);

            if (Student::withoutTrashed()->where('email', $valdatedData['email'])->exists()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'This email address is already registered.');
            }
            
            // Check for existing phone
            if (Student::withoutTrashed()->where('phone', $valdatedData['phone'])->exists()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'This phone number is already registered.');
            }

            $student =  Student::create($valdatedData);
            return  redirect()->route('student.show')->with('success', 'Student Created succuesfully');
        } catch (Exception $e) {

             Log::error('Exception caught:', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ]);

            return redirect()->back()->with('error', 'Something Went Wrong.Please try again Later')->withInput();
        }

        //validate the request
    }

    public function updateStudent(StudentFormRequest $request,Student $student){

            $updateData =  $request->validated();

            // dd('ok');
           
            $student->update($updateData);

            return  redirect()->route('student.show')->with('success', 'Student Record Updated succuesfully');


    }

    public function destroy(Student $student){
        
        $student->delete();

        return  redirect()->route('student.show')->with('success', 'Student Record Deleted succuesfully');

    }
}
