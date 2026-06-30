<?php

namespace App\Http\Controllers\API;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::get();
        return response()->json(data:[
            "status" => "success",
            "data" => $students
        ], status:200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator::make($request->all(), [
            'name' => 'required|min:4',
            'email' => 'required|unique:students,email',
            'password' => 'required'
           // 'gender' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=> 'error',
                'data'=> $validator->errors()
            ], 422);
        } 
        // Save the data
        $student = Student::create([
            'name'=> $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password) // Hash the password
            //'gender' => 'gender' 
        ]);
        return response()->json([
            'status'=> 'success',
            'message' => 'Student Created Successfully',
            'data'=> $student
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::find($id);
        if ($student) {
            return response()->json([
                'status'=> 'success',
                'data'=> $student
            ], 200);
         } else {
            return response()->json([
                'status'=> 'error',
                'message'=> 'No User Found'
            ], 400);
         }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //VAlidate
        $student = Student::find($id);

        if(!$student) {
                return response()->json([
                    'status'=> 'error',
                    'message'=> 'No Student Data Found'
                ], 404);
        }

        $validator = validator::make($request->all(), [
                     'email' => 'required|email|unique:students,email,' . $id
                    ]); 
            
        if($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 422);
        }
        
            $student->email = $request->email;
            $student->save();
            return response()->json([
                'status'=> 'success',
                'message' => 'student Update Succesfully',
                'data'=> $student
            ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        if(!$student) {
            return response()->json([
                    'status'=> 'error',
                    'message'=> 'No Student Data Found'
            ], 404);
        }
        $student->delete();
        return response()->json([
            'status'=> 'success',
            'message'=> 'Student Data Deleted Successfully'
        ], 200);
    }
}
