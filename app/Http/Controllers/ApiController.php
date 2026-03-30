<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        $response = Http::asForm()->post('https://quiztoxml.ucas.edu.ps/api/login', [
            'username' => $request->username,
            'password' => $request->password,
        ]);

        $data = $response->json();

        if (!isset($data['Token'])) {
            return response()->json(['message' => 'اسم المستخدم او كلمة المرور خطا']);
        }

        Student::create([
            'student_id' => $data['data']['user_id'],
            'name' => $data['data']['user_ar_name'],
            'token' => $data['Token'],
        ]);


        return response()->json(['message' => 'success', 'data' => $data]);
    }

    public function getTable()
    {
        $student = Student::first();

        $response = Http::post('https://quiztoxml.ucas.edu.ps/api/get-table', [
            'user_id' => $student->student_id,
            'token' => $student->token,
        ]);

        $data = $response->json();

        foreach ($data['data'] as $course) {
            Course::create([
                'subject_name' => $course['subject_name'],
                'subject_no'   => $course['subject_no'],
                'teacher_name' => $course['teacher_name'],
            ]);
        }

        $courses = Course::all();
        return response()->json(['message' => 'success', 'data' => $courses]);
    }
}
